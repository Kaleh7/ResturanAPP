@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
    <h1>Add Employee</h1>

    <form method="POST" action="{{ url('/employees') }}" class="form-box">
        @csrf

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
        @error('name')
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

        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="admin" @selected(old('role') === 'admin')>admin</option>
            <option value="operation" @selected(old('role') === 'operation')>operation</option>
        </select>
        @error('role')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Save</button>
        <a href="{{ route('employees.index') }}">Back</a>
    </form>
@endsection
