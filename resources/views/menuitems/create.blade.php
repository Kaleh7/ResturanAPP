@extends('layouts.app')

@section('title', 'Add Menu Item')

@section('content')
    <h1>Add Menu Item</h1>

    <form method="POST" action="{{ url('/menuitems') }}" class="form-box">
        @csrf

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="20" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="price">Price</label>
        <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="1" required>
        @error('price')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="section_id">Section</label>
        <select id="section_id" name="section_id" required>
            @foreach ($sections as $section)
                <option value="{{ $section->id }}"
                    @selected((int) old('section_id') === $section->id)>
                    {{ $section->name }}
                </option>
            @endforeach
        </select>
        @error('section_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Save</button>
        <a href="{{ route('menuitems.index') }}">Back</a>
    </form>
@endsection
