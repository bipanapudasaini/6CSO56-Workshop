@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

    <h1>Course Details</h1>

    <a href="{{ route('courses.index') }}">Back to Course List</a>

    <hr>

    <p><strong>ID:</strong> {{ $course->id }}</p>

    <p><strong>Course Name:</strong> {{ $course->name }}</p>

    <p><strong>Course Code:</strong> {{ $course->course_code }}</p>

    <p><strong>Description:</strong> {{ $course->description ?? 'Not provided' }}</p>

    <p><strong>Credits:</strong> {{ $course->credits ?? 'Not provided' }}</p>

    <br>

    <a href="{{ route('courses.edit', $course) }}">Edit Course</a>

@endsection