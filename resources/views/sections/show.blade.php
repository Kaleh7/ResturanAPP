@extends('layouts.app')

@section('title', $sections->name)

@section('content')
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
@endsection
