<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $employee->name }}</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; }
        .card { border: 1px solid #ddd; border-radius: 6px; padding: 20px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <h1>Employee Details</h1>

    <div class="card">
        <p><strong>ID:</strong> {{ $employee->id }}</p>
        <p><strong>Name:</strong> {{ $employee->name }}</p>
        <p><strong>Role:</strong> {{ $employee->role }}</p>
    </div>

    <a href="{{ route('employees.edit', $employee) }}">Edit</a> |
    <a href="{{ route('employees.index') }}">Back</a>
</body>
</html>