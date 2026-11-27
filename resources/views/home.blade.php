@extends('layouts.app')
@section('content')
<section class="hero"><h1>Tasks for Today</h1><p class="lead">A Laravel task management system with full CRUD, authentication, soft archiving, and completion email notifications.</p><p><a class="button" href="{{ route('tasks.index') }}">View Tasks</a>@guest <a class="button secondary" href="{{ route('login') }}">Log in</a>@endguest</p></section>
@endsection
