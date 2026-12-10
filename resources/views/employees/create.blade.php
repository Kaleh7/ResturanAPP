<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .error { color: #dc2626; font-size: 0.9em; margin-top: 4px; }
        button { margin-top: 16px; padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Add Employee</h1>

    <form method="POST" action="{{ url('/employees') }}">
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
</body>
</html>