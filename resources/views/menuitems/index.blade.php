<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu Items</title>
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
    <h1>Menu Items</h1>
    <a href="{{ url('/menuitems/create') }}" class="button">+ Add Menu Item</a>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Section</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menuItems as $menuItem)
                <tr>
                    <td>{{ $menuItem->id }}</td>
                    <td><a href="{{ route('menuitems.show', $menuItem) }}">{{ $menuItem->name }}</a></td>
                    <td>{{ $menuItem->price }}</td>
                    <td>{{ $menuItem->section?->name ?? '-' }}</td>
                    <td>
                        <a href="{{ url('/menuitems/edit/'.$menuItem->id) }}">Edit</a>
                        <form method="POST" action="{{ url('/menuitems/'.$menuItem->id) }}"
                              onsubmit="return confirm('Delete this menu item?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No menu items yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>