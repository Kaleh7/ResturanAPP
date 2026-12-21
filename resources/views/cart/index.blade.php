@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
    <h1>Your Cart</h1>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Section</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cartItems as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->section?->name ?? '-' }}</td>
                    <td>{{ $item->price }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.update', $item) }}">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="qty" class="qty-input" value="{{ $item->pivot->qty }}" min="1" max="99" required>
                            <button type="submit">Update</button>
                        </form>
                    </td>
                    <td>{{ $item->price * $item->pivot->qty }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.destroy', $item) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Remove</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Your cart is empty.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Total</td>
                <td colspan="2">{{ $total }}</td>
            </tr>
        </tfoot>
    </table>

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf
        <button type="submit" class="button-green">Place order</button>
    </form>

    <h2>Add Menu Items</h2>
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Section</th>
                <th>Price</th>
                <th>Add to Cart</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menuItems as $menuItem)
                <tr>
                    <td>{{ $menuItem->name }}</td>
                    <td>{{ $menuItem->section?->name ?? '-' }}</td>
                    <td>{{ $menuItem->price }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.store') }}">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $menuItem->id }}">
                            <input type="number" name="qty" class="qty-input" value="1" min="1" max="99" required>
                            <button type="submit">Add</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No menu items available.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
