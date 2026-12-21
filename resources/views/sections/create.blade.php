@extends('layouts.app')

@section('title', 'Add Section')

@section('content')
    <h1>Add Section</h1>

    <form method="POST" action="{{ route('sections.store') }}" class="form-box">
        @csrf

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Save</button>
        <a href="{{ route('sections.index') }}">Back</a>
    </form>
@endsection
