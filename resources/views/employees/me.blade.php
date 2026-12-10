<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Profile</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; }
        .card { border: 1px solid #ddd; border-radius: 6px; padding: 20px; margin-bottom: 16px; }
        button { padding: 8px 16px; background: #dc2626; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Employee Profile</h1>

    <div class="card">
        <p><strong>Name:</strong> {{ $employee->name }}</p>
        <p><strong>Email:</strong> {{ $employee->email }}</p>
        <p><strong>Role:</strong> {{ $employee->role }}</p>
    </div>

    <form method="POST" action="{{ route('employees.logout') }}">
        @csrf
        <button type="submit">Log Out</button>
    </form>
</body>
</html>