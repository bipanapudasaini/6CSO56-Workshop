@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

    <h1>Edit Student Details</h1>

    <a href="{{ route('students.index') }}">Back to Student List</a>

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

    <form action="{{ route('students.update', $student) }}" method="POST">

        @csrf
        @method('PUT')

        @include('student._form')

        <button type="submit">Update Student</button>

    </form>

@endsection