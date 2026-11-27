@extends('layouts.app')
@section('content')
<div class="card"><h1>{{ $customer->full_name }}</h1><p><b>Email:</b> {{ $customer->email }}</p><p><b>Phone:</b> {{ $customer->phone }}</p><p><b>Address:</b> {{ $customer->address }}</p><a class="button secondary" href="{{ route('customers.index') }}">Back</a></div>
@endsection
