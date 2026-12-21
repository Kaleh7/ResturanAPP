@extends('layouts.app')

@section('title', 'Sections')

@section('content')
    <h1>Sections</h1>
    <a href="{{ route('sections.create') }}" class="button">+ Add Section</a>

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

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
@endsection
