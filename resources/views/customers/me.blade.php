<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; }
        .card { border: 1px solid #ddd; border-radius: 6px; padding: 20px; margin-bottom: 16px; }
        button { padding: 8px 16px; background: #dc2626; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>My Profile</h1>

    <div class="card">
        <p><strong>Name:</strong> {{ $customer->name }}</p>
        <p><strong>Phone:</strong> {{ $customer->phone_number }}</p>
        <p><strong>Email:</strong> {{ $customer->email }}</p>
    </div>

    <form method="POST" action="{{ route('customers.logout') }}">
        @csrf
        <button type="submit">Log Out</button>
    </form>
</body>
</html>