@extends('layouts.app')

@section('title', $employee->name)

@section('content')
    <h1>Employee Details</h1>

    <div class="card">
        <p><strong>ID:</strong> {{ $employee->id }}</p>
        <p><strong>Name:</strong> {{ $employee->name }}</p>
        <p><strong>Email:</strong> {{ $employee->email }}</p>
        <p><strong>Role:</strong> {{ $employee->role }}</p>
    </div>

    <a href="{{ route('employees.edit', $employee) }}">Edit</a> |
    <a href="{{ route('employees.index') }}">Back</a>
@endsection
