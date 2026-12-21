@extends('layouts.app')

@section('title', 'Employee Login')

@section('content')
    <h1>Employee Log In</h1>

    <form method="POST" action="{{ route('employee.login.attempt') }}" class="form-box">
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Log In</button>
    </form>
@endsection
