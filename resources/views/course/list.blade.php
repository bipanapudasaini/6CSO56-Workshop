<!DOCTYPE html>
<html>
<head>
    <title>Course List</title>
</head>
<body>

    <h1>Course List</h1>

    <a href="/courses/create">Add New Course</a>

    <br><br>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($courses->count() > 0)

        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Course Code</th>
                <th>Credits</th>
                <th>Action</th>
            </tr>

            @foreach($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->course_code }}</td>
                    <td>{{ $course->credits ?? 'N/A' }}</td>
                    <td>
                        <a href="/courses/{{ $course->id }}">View</a>
                        |
                        <a href="/courses/{{ $course->id }}/edit">Edit</a>
                        |
                        <form action="/courses/{{ $course->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" onclick="return confirm('Are you sure you want to delete this course?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </table>

    @else
        <p>No courses found.</p>
    @endif

</body>
</html>