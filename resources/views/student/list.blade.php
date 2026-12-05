@extends('layouts.app')

@section('title', 'Student List')

@section('content')
@if (session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
@endif

    <h1>Student List</h1>

    <a href="{{ route('students.create') }}">Add New Student</a>

    <br><br>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($students->count() > 0)

        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>

            @foreach($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>
                        <a href="{{ route('students.show', $student) }}">View</a> |

                        <a href="{{ route('students.edit', $student) }}">Edit</a> |

                        <x-delete-button :action="route('students.destroy', $student)" />
                    </td>
                </tr>
            @endforeach

        </table>

    @else
        <p>No students found.</p>
    @endif

@endsection