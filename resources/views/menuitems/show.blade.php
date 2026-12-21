@extends('layouts.app')

@section('title', $menuItem->name)

@section('content')
    <h1>Menu Item Details</h1>

    <div class="card">
        <p><strong>ID:</strong> {{ $menuItem->id }}</p>
        <p><strong>Name:</strong> {{ $menuItem->name }}</p>
        <p><strong>Price:</strong> {{ $menuItem->price }}</p>
        <p><strong>Section:</strong> {{ $menuItem->section?->name ?? '-' }}</p>
    </div>

    <a href="{{ url('/menuitems/edit/'.$menuItem->id) }}">Edit</a> |
    <a href="{{ route('menuitems.index') }}">Back</a>
@endsection
