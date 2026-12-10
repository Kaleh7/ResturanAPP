<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sections</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .button { display: inline-block; padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 4px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
        th { background: #f3f4f6; }
        form { display: inline; }
    </style>
</head>
<body>
    <h1>Sections</h1>
    <a href="{{ route('sections.create') }}" class="button">+ Add Section</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sections as $section)
                <tr>
                    <td>{{ $section->id }}</td>
                    <td><a href="{{ route('sections.show', $section) }}">{{ $section->name }}</a></td>
                    <td>
                        <a href="{{ route('sections.edit', $section) }}">Edit</a>
                        <form method="POST" action="{{ route('sections.delete', $section) }}"
                              onsubmit="return confirm('Delete this section?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">No sections yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>