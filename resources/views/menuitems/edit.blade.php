<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu Item</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .error { color: #dc2626; font-size: 0.9em; margin-top: 4px; }
        button { margin-top: 16px; padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Edit Menu Item</h1>

    <form method="POST" action="{{ url('/menuitems/'.$menuItem->id) }}">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $menuItem->name) }}" maxlength="20" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="price">Price</label>
        <input type="number" id="price" name="price" value="{{ old('price', $menuItem->price) }}" min="0" step="1" required>
        @error('price')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="section_id">Section</label>
        <select id="section_id" name="section_id" required>
            @foreach ($sections as $section)
                <option value="{{ $section->id }}"
                    @selected((int) old('section_id', $menuItem->section_id) === $section->id)>
                    {{ $section->name }}
                </option>
            @endforeach
        </select>
        @error('section_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Update</button>
        <a href="{{ route('menuitems.index') }}">Back</a>
    </form>
</body>
</html>