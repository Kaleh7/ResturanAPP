@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <h1>Orders</h1>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->customer?->name ?? 'Unknown' }}</td>
                    <td>
                        <ul style="margin: 0; padding-left: 18px;">
                            @foreach ($order->items as $item)
                                <li>{{ $item->menuItem?->name ?? 'Deleted item' }} &times; {{ $item->qty }} ({{ $item->price }} each)</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>{{ $order->total }}</td>
                    <td>
                        <div class="status status-{{ $order->status }}" style="margin-bottom: 6px;">{{ $order->status }}</div>
                        <form method="POST" action="{{ route('orders.status', $order) }}">
                            @csrf
                            @method('PATCH')
                            <select name="status">
                                @foreach (['pending', 'preparing', 'delivered', 'cancelled'] as $status)
                                    <option value="{{ $status }}" @selected($order->status === $status)>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
