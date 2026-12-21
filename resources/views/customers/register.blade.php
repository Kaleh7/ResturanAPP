@extends('layouts.app')

@section('title', 'Customer Register')

@section('content')
    <h1>Register</h1>

    <form method="POST" action="{{ route('customers.register.store') }}" class="form-box">
        @csrf

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="phone_number">Phone Number</label>
        <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required>
        @error('phone_number')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password">Password</label>
        <input type="password" id="password" name="password" minlength="8" required>
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="{{ route('customers.login') }}">Log in</a></p>
@endsection
