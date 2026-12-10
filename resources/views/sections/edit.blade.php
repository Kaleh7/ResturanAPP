<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Section</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .error { color: #dc2626; font-size: 0.9em; margin-top: 4px; }
        button { margin-top: 16px; padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Edit Section</h1>

    <form method="POST" action="{{ route('section.update', $section) }}">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $section->name) }}" maxlength="255" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Update</button>
        <a href="{{ route('sections.index') }}">Back</a>
    </form>
</body>
</html>