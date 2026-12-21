@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
    <h1>My Orders</h1>

    @forelse ($orders as $order)
        <div class="order-card">
            <div class="order-header">
                <div>
                    <strong>Order #{{ $order->id }}</strong>
                    <span>— {{ $order->created_at->format('Y-m-d H:i') }}</span>
                </div>
                <span class="status status-{{ $order->status }}">{{ $order->status }}</span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->menuItem?->name ?? 'Deleted item' }}</td>
                            <td>{{ $item->price }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>{{ $item->price * $item->qty }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Total</td>
                        <td>{{ $order->total }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @empty
        <p>You have not placed any orders yet.</p>
    @endforelse
@endsection
