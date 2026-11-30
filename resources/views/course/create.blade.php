
<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>

    <h1>Add New Course</h1>

    <a href="/courses">Back to Courses</a>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/courses" method="POST">
        @csrf

        <div>
            <label>Course Name:</label>
            <input type="text" name="course_name"
                   value="{{ old('course_name') }}" required>
        </div>

        <br>

        <div>
            <label>Course Code:</label>
            <input type="text" name="course_code"
                   value="{{ old('course_code') }}" required>
        </div>

        <br>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label>Duration:</label>
            <input type="text" name="duration"
                   value="{{ old('duration') }}" required>
        </div>

        <br>

        <button type="submit">Create Course</button>
    </form>

</body>
</html>
