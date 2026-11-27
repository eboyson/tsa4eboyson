@extends('layouts.app')
@section('content')
<div class="card"><h1>{{ $user->full_name }}</h1><p><b>Username:</b> {{ $user->username }}</p><p><b>Email:</b> {{ $user->email }}</p><a class="button secondary" href="{{ route('users.index') }}">Back</a></div>
@endsection
