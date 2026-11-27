@extends('layouts.app')
@section('content')
<div class="card" style="max-width:500px;margin:auto"><h1>Log in</h1>
<form method="POST" action="{{ route('login.store') }}">@csrf
<p><label>Username</label><input name="username" value="{{ old('username') }}" required>@error('username')<small>{{ $message }}</small>@enderror</p>
<p><label>Password</label><input type="password" name="password" required>@error('password')<small>{{ $message }}</small>@enderror</p>
<button class="button">Log in</button> <a href="{{ route('register') }}">Register</a>
</form></div>
@endsection
