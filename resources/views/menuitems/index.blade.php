@extends('layouts.app')

@section('title', 'Menu Items')

@section('content')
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
@endsection
