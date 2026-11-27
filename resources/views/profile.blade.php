@extends('layouts.app')
@section('content')
<section class="card"><h1>Profile</h1><p>This page is viewable by anyone. Sign in to manage tasks and account records.</p>@auth<p><strong>Signed-in user:</strong> {{ auth()->user()->full_name }}</p>@else<p><a class="button" href="{{ route('login') }}">Log in</a></p>@endauth</section>
@endsection
