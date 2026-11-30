
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>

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

    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Course Name:</label>
            <input type="text" name="course_name"
                   value="{{ old('course_name', $course->course_name) }}" required>
        </div>

        <br>

        <div>
            <label>Course Code:</label>
            <input type="text" name="course_code"
                   value="{{ old('course_code', $course->course_code) }}" required>
        </div>

        <br>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description', $course->description) }}</textarea>
        </div>

        <br>

        <div>
            <label>Duration:</label>
            <input type="text" name="duration"
                   value="{{ old('duration', $course->duration) }}" required>
        </div>

        <br>

        <button type="submit">Update Course</button>
    </form>

</body>
</html>
