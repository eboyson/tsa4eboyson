@extends('layouts.app')
@section('content')
<div class="card"><h1>{{ $task->title }}</h1><p>{{ $task->description ?: 'No description provided.' }}</p><p><strong>Due:</strong> {{ optional($task->due_date)->format('M d, Y') ?? 'No date' }}</p><p><strong>Priority:</strong> {{ ucfirst($task->priority) }} | <strong>Status:</strong> {{ str_replace('_',' ',ucfirst($task->status)) }}</p>@auth<a class="button" href="{{ route('tasks.edit',$task) }}">Edit Task</a>@endauth <a class="button secondary" href="{{ route('tasks.index') }}">Back</a></div>
@endsection
