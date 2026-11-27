@extends('layouts.app')
@section('content')
<div class="card"><h1>Edit Task</h1><form method="POST" action="{{ route('tasks.update',$task) }}">@csrf @method('PATCH')
<p><label>Title</label><input name="title" value="{{ old('title',$task->title) }}" required>@error('title')<small>{{ $message }}</small>@enderror</p>
<p><label>Description</label><textarea name="description" rows="4" style="width:100%">{{ old('description',$task->description) }}</textarea>@error('description')<small>{{ $message }}</small>@enderror</p>
<p><label>Due date</label><input type="date" name="due_date" value="{{ old('due_date',optional($task->due_date)->format('Y-m-d')) }}"></p>
<p><label>Priority</label><select name="priority">@foreach(['low','medium','high'] as $p)<option value="{{ $p }}" @selected(old('priority',$task->priority)===$p)>{{ ucfirst($p) }}</option>@endforeach</select></p>
<p><label>Status</label><select name="status">@foreach(['pending','in_progress','done'] as $s)<option value="{{ $s }}" @selected(old('status',$task->status)===$s)>{{ str_replace('_',' ',ucfirst($s)) }}</option>@endforeach</select></p>
<button class="button">Update Task</button> <a href="{{ route('tasks.index') }}">Cancel</a></form></div>
@endsection
