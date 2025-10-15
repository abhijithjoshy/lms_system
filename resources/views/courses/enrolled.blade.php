@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Enrolled Courses</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $course)
            <tr>
                <td>{{ $course->title }}</td>
                <td>{{ $course->description }}</td>
                <td>{{ $course->price }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
