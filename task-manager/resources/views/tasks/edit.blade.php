@extends('layout')

@section('content')
<h1>Edit Task</h1>

<form action="{{ route('tasks.update', $task) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Task Name:</label>
    <input type="text" name="name" value="{{ old('name', $task->name) }}" required>
    <label>Description:</label>
    <textarea name="description">{{ old('description', $task->description) }}</textarea>
    <label>Completed:</label>
    <input type="checkbox" name="completed" value="1" {{ $task->completed ? 'checked' : '' }}>
    <input type="submit" value="Update Task">
</form>
@endsection
