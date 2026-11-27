@extends('layouts.app')
@section('content')
<div class="card"><h1>Create Task</h1><form method="POST" action="{{ route('tasks.store') }}">@csrf
<p><label>Title</label><input name="title" value="{{ old('title') }}" required>@error('title')<small>{{ $message }}</small>@enderror</p>
<p><label>Description</label><textarea name="description" rows="4" style="width:100%">{{ old('description') }}</textarea>@error('description')<small>{{ $message }}</small>@enderror</p>
<p><label>Due date</label><input type="date" name="due_date" value="{{ old('due_date') }}">@error('due_date')<small>{{ $message }}</small>@enderror</p>
<p><label>Priority</label><select name="priority"><option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option></select></p>
<p><label>Status</label><select name="status"><option value="pending">Pending</option><option value="in_progress">In progress</option><option value="done">Done</option></select></p>
<button class="button">Save Task</button> <a href="{{ route('tasks.index') }}">Cancel</a></form></div>
@endsection
