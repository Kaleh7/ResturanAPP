<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $menuItem->name }}</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; }
        .card { border: 1px solid #ddd; border-radius: 6px; padding: 20px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <h1>Menu Item Details</h1>

    <div class="card">
        <p><strong>ID:</strong> {{ $menuItem->id }}</p>
        <p><strong>Name:</strong> {{ $menuItem->name }}</p>
        <p><strong>Price:</strong> {{ $menuItem->price }}</p>
        <p><strong>Section:</strong> {{ $menuItem->section?->name ?? '-' }}</p>
    </div>

    <a href="{{ url('/menuitems/edit/'.$menuItem->id) }}">Edit</a> |
    <a href="{{ route('menuitems.index') }}">Back</a>
</body>
</html>