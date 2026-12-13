<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    {{-- Student Search --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name, email or phone..."
        >
    </div>

    {{-- Student Table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    {{-- Student Pagination --}}
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

    </div>

    <script>

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;

        let studentSearchTimeout;

        // Select HTML elements
        const searchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        // Load students using Fetch API
        async function loadStudents(page = 1) {

            // Abort previous request
            if (studentController) {
                studentController.abort();
            }

            // Create new AbortController
            studentController = new AbortController();

            // Get search value
            const search = searchInput.value;

            // Build request URL
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params}`;

            try {

                // Send Fetch request
                const response = await fetch(url, {
                    signal: studentController.signal
                });

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to load students');
                }

                // Convert response to JSON
                const data = await response.json();

                // Render students
                renderStudents(data);

                // Update pagination state
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Update pagination controls
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Handle cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                // Handle genuine errors
                console.error(error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Render student table
        function renderStudents(data) {

            let studentTableRows = '';

            // Check if students exist
            if (data.students.length === 0) {

                studentTableRows = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

                studentTableBody.innerHTML = studentTableRows;
                return;
            }

            // Create table rows
            data.students.forEach(student => {

                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone}</td>

                        <td>
                            <a href="/students/${student.id}">View</a>

                            <a href="/students/${student.id}/edit">Edit</a>

                            <form
                                action="/students/${student.id}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >

                                <input
                                    type="hidden"
                                    name="_token"
                                    value="{{ csrf_token() }}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button type="submit" class="btn">
                                    Delete
                                </button>

                            </form>
                        </td>
                    </tr>
                `;
            });

            studentTableBody.innerHTML = studentTableRows;
        }

        // Update pagination controls
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            const previousButton = document.querySelector(
                '#student-previous'
            );

            const nextButton = document.querySelector(
                '#student-next'
            );

            const pageLabel = document.querySelector(
                '#student-page'
            );

            // Disable Previous on first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display current page
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        // Load first page when page opens
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });

        // Next button
        document.querySelector('#student-next')
            .addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {

                    loadStudents(currentStudentPage + 1);

                }

            });

        // Previous button
        document.querySelector('#student-previous')
            .addEventListener('click', function () {

                if (currentStudentPage > 1) {

                    loadStudents(currentStudentPage - 1);

                }

            });

        // Debounced student search
        searchInput.addEventListener('input', function () {

            // Cancel previous timeout
            clearTimeout(studentSearchTimeout);

            // Start new timeout
            studentSearchTimeout = setTimeout(function () {

                // Search always starts from page 1
                loadStudents(1);

            }, 300);

        });

    </script>

</x-layouts.app>
