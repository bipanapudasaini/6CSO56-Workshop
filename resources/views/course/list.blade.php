@extends('layouts.app')

@section('title', 'Course List')

@section('content')
@if (session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
@endif

    <h1>Course List</h1>

    <a href="{{ route('courses.create') }}">Add New Course</a>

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
                        <a href="{{ route('courses.show', $course) }}">View</a> |

                        <a href="{{ route('courses.edit', $course) }}">Edit</a> |

                        <x-delete-button :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @endforeach

        </table>

    @else
        <p>No courses found.</p>
    @endif

@endsection