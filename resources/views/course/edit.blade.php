@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

    <h1>Edit Course Details</h1>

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

    <form action="{{ route('courses.update', $course) }}" method="POST">

        @csrf
        @method('PUT')

        @include('course._form')

        <button type="submit">Update Course</button>

    </form>

@endsection