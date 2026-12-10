<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\Customer;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems = $this->customer()->cart()->with('section')->get();

        return view('cart.index', [
            'cartItems' => $cartItems,
            'total'     => $cartItems->sum(fn (MenuItem $item): int => $item->price * $item->pivot->qty),
            'menuItems' => MenuItem::with('section')->orderBy('name')->get(),
        ]);
    }

    public function store(AddToCartRequest $request): RedirectResponse
    {
        $customer = $this->customer();
        $itemId = $request->integer('item_id');
        $qty = $request->integer('qty', 1);

        $existing = $customer->cart()->whereKey($itemId)->first();
        if ($existing) {
            $customer->cart()->updateExistingPivot($itemId, [
                'qty' => min($existing->pivot->qty + $qty, 99),
            ]);
        } else {
            $customer->cart()->attach($itemId, ['qty' => $qty]);
        }

        return redirect()->route('cart.index')->with('success', 'Item added to your cart.');
    }

    public function update(UpdateCartItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $updated = $this->customer()->cart()->updateExistingPivot($menuItem->id, [
            'qty' => $request->integer('qty'),
        ]);
        abort_if($updated === 0, 404);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $this->customer()->cart()->detach($menuItem->id);

        return redirect()->route('cart.index')->with('success', 'Item removed from your cart.');
    }

    private function customer(): Customer
    {
        return Auth::guard('customer')->user();
    }
}