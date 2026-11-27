@extends('layouts.app')
@section('content')
<div class="card" style="max-width:500px;margin:auto"><h1>Create Account</h1>
<form method="POST" action="{{ route('register.store') }}">@csrf
<p><label>Username</label><input name="username" value="{{ old('username') }}" required>@error('username')<small>{{ $message }}</small>@enderror</p>
<p><label>Full name</label><input name="full_name" value="{{ old('full_name') }}" required>@error('full_name')<small>{{ $message }}</small>@enderror</p>
<p><label>Email</label><input type="email" name="email" value="{{ old('email') }}">@error('email')<small>{{ $message }}</small>@enderror</p>
<p><label>Password</label><input type="password" name="password" required minlength="8">@error('password')<small>{{ $message }}</small>@enderror</p>
<p><label>Confirm password</label><input type="password" name="password_confirmation" required minlength="8"></p>
<button class="button">Register</button></form></div>
@endsection
