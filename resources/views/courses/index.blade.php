@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Courses</h1>
    @if(auth()->user()->role_id == 1)
    <div style="text-align: right">

        <a href="{{ route('courses.create') }}" class="btn btn-primary mb-3">Add Course</a>
    </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $course)
            <tr>
                <td>{{ $course->title }}</td>
                <td>{{ $course->description }}</td>
                <td>{{ $course->price }}</td>
                <td>
                    @php
                        $enrolled = false;
                        if(auth()->user()->role_id == 2) {
                            $enrolled = DB::table('student_courses')
                                ->where('student_id', auth()->id())
                                ->where('course_id', $course->id)
                                ->exists();
                        }
                    @endphp
                    @if(auth()->user()->role_id == 1)
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    @elseif(auth()->user()->role_id == 2 && !$enrolled)
                        <form action="{{ route('courses.enroll', $course->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Enroll</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection