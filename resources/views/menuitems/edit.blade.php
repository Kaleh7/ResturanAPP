@extends('layouts.app')

@section('title', 'Edit Menu Item')

@section('content')
    <h1>Edit Menu Item</h1>

    <form method="POST" action="{{ url('/menuitems/'.$menuItem->id) }}" class="form-box">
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
@endsection
