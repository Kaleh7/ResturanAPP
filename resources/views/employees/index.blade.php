@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <h1>Employees</h1>

    <div class="toolbar">
        <a href="{{ route('employees.create') }}" class="button">+ Add Employee</a>
        <form method="POST" action="{{ route('employee.logout') }}">
            @csrf
            <button type="submit" class="button-danger">Log out</button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>{{ $employee->id }}</td>
                    <td><a href="{{ route('employees.show', $employee) }}">{{ $employee->name }}</a></td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->role }}</td>
                    <td>
                        <a href="{{ route('employees.edit', $employee) }}">Edit</a>
                        <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                              onsubmit="return confirm('Delete this employee?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No employees yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
