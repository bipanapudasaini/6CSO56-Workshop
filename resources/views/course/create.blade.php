@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

    <h1>Register New Course</h1>

    <a href="{{ route('courses.index') }}">Back to Course List</a>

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

    <form action="{{ route('courses.store') }}" method="POST">

        @csrf

        @include('course._form')

        <button type="submit">Save Course</button>

    </form>

@endsection