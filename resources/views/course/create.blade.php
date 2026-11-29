<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>

    <h1>Register New Course</h1>

    <a href="/courses">Back to Course List</a>

    <br><br>

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/courses" method="POST">

        @csrf

        <label>Course Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
        <br><br>

        <label>Course Code:</label><br>
        <input type="text" name="course_code" value="{{ old('course_code') }}" required>
        <br><br>

        <label>Description:</label><br>
        <textarea name="description">{{ old('description') }}</textarea>
        <br><br>

        <label>Credits:</label><br>
        <input type="number" name="credits" value="{{ old('credits') }}" min="1" max="100">
        <br><br>

        <button type="submit">Save Course</button>

    </form>

</body>
</html>