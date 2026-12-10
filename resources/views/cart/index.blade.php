<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <style>
        body { font-family: sans-serif; max-width: 850px; margin: 40px auto; padding: 0 20px; }
        .alert { padding: 10px 14px; background: #dcfce7; color: #166534; border-radius: 4px; margin-bottom: 16px; }
        .error { padding: 10px 14px; background: #fee2e2; color: #991b1b; border-radius: 4px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
        th, tfoot td { background: #f3f4f6; font-weight: bold; }
        input[type="number"] { width: 65px; padding: 4px; }
        form { display: inline; }
    </style>
</head>
<body>
    <h1>Your Cart</h1>
    <p><a href="{{ route('customers.me') }}">My Profile</a></p>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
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
                            <input type="number" name="qty" value="{{ $item->pivot->qty }}" min="1" max="99" required>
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
                            <input type="number" name="qty" value="1" min="1" max="99" required>
                            <button type="submit">Add</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No menu items available.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>