@extends('layout')

@section('content')
<h1>Create Task</h1>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf
    <label>Task Name:</label>
    <input type="text" name="name" value="{{ old('name') }}" required>
    <label>Description:</label>
    <textarea name="description">{{ old('description') }}</textarea>
    <input type="submit" value="Create Task">
</form>
@endsection
