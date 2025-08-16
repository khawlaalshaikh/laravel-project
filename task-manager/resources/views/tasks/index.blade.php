@extends('layout')

@section('content')
<h1>Task List</h1>

<div class="search-box">
    <form method="GET" action="{{ route('tasks.index') }}">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search tasks...">
        <button type="submit">Search</button>
        <a href="{{ route('tasks.create') }}" class="button">+ Add Task</a>
    </form>
</div>

<table>
    <tr>
        <th>Name</th>
        <th>Description</th>
        <th>Completed</th>
        <th>Actions</th>
    </tr>
    @foreach($tasks as $task)
    <tr>
        <td>{{ $task->name }}</td>
        <td>{{ $task->description }}</td>
        <td style="color: {{ $task->completed ? 'green' : 'red' }}; font-weight: bold;">
    {{ $task->completed ? '✔ Completed' : '✘ Pending' }}
</td>

        <td>
            <a href="{{ route('tasks.edit', $task) }}" class="button">Edit</a>
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                @csrf
                @method('DELETE')
                <input type="submit" value="Delete">
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $tasks->links() }}
@endsection
