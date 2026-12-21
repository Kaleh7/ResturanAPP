@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <h1>My Profile</h1>

    <div class="card">
        <p><strong>Name:</strong> {{ $customer->name }}</p>
        <p><strong>Phone:</strong> {{ $customer->phone_number }}</p>
        <p><strong>Email:</strong> {{ $customer->email }}</p>
    </div>

    <form method="POST" action="{{ route('customers.logout') }}">
        @csrf
        <button type="submit" class="button-danger">Log Out</button>
    </form>
@endsection
