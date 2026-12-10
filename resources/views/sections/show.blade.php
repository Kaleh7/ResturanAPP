<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $sections->name }}</title>
    <style>
        body { font-family: sans-serif; max-width: 700px; margin: 40px auto; padding: 0 20px; }
        table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>{{ $sections->name }}</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sections->menuItems as $menuItem)
                <tr>
                    <td>{{ $menuItem->id }}</td>
                    <td><a href="{{ route('menuitems.show', $menuItem) }}">{{ $menuItem->name }}</a></td>
                    <td>{{ $menuItem->price }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No menu items in this section.</td></tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('sections.edit', $sections) }}">Edit</a> |
    <a href="{{ route('sections.index') }}">Back</a>
</body>
</html>