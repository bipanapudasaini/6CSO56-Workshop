@extends('layouts.app')

@section('title', 'Add Student')

@section('content')

    <h1>Register New Student</h1>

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

    <form action="{{ route('students.store') }}" method="POST">

        @csrf

        @include('student._form')

        <button type="submit">Save Student</button>

    </form>

@endsection