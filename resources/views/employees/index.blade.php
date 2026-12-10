<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employees</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .button { display: inline-block; padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 4px; margin-bottom: 16px; }
        .alert { padding: 10px 14px; background: #dcfce7; color: #166534; border-radius: 4px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
        th { background: #f3f4f6; }
        form { display: inline; }
    </style>
</head>
<body>
    <h1>Employees</h1>
    <a href="{{ route('employees.create') }}" class="button">+ Add Employee</a>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>{{ $employee->id }}</td>
                    <td><a href="{{ route('employees.show', $employee) }}">{{ $employee->name }}</a></td>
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
                <tr><td colspan="4">No employees yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>