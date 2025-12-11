<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Show cart items
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $items = $user?->cartItems()->with('product')->get() ?? collect();
        $total = $items->sum(fn($i) => $i->price * $i->quantity);

        return view('user.cart', compact('items', 'total'));
    }

    // Add product to cart
    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user) return redirect()->route('login');

        $qty = (int) $request->input('quantity', 1);

        $item = CartItem::firstOrNew([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $item->quantity = $item->exists ? $item->quantity + $qty : $qty;
        $item->price = $product->price;
        $item->save();

        return redirect()->route('cart.index')->with('success', 'Added to cart.');
    }

    // Update cart item
    public function update(Request $request, CartItem $cartItem)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || $cartItem->user_id !== $user->id) abort(403);

        $request->validate(['quantity' => 'required|integer|min:1']);
        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return back()->with('success', 'Cart updated.');
    }

    // Remove cart item
    public function remove(CartItem $cartItem)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || $cartItem->user_id !== $user->id) abort(403);

        $cartItem->delete();
        return back()->with('success', 'Removed.');
    }
}
