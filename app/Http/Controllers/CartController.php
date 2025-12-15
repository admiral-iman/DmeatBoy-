<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Produk;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CartController extends Controller
{
    /**
     * Display user's cart.
     */
    public function index()
    {
        try {
            $cartItems = Cart::with('produk')
                ->where('user_id', auth()->id())
                ->get();

            $total = $cartItems->sum(function ($item) {
                return $item->produk ? ($item->produk->price * $item->quantity) : 0;
            });

            return Inertia::render('Cart/Index', [
                'cartItems' => $cartItems,
                'total' => $total,
            ]);
        } catch (\Exception $e) {
            return Inertia::render('Cart/Index', [
                'cartItems' => [],
                'total' => 0,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Add product to cart.
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::where('user_id', auth()->id())
            ->where('produk_id', $validated['produk_id'])
            ->first();

        if ($cartItem) {
            // Update quantity if already in cart
            $cartItem->quantity += $validated['quantity'];
            $cartItem->save();
        } else {
            // Create new cart item
            Cart::create([
                'user_id' => auth()->id(),
                'produk_id' => $validated['produk_id'],
                'quantity' => $validated['quantity'],
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'action' => 'required|in:increase,decrease',
        ]);

        $cartItem = Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($validated['action'] === 'increase') {
            $cartItem->quantity += 1;
        } elseif ($validated['action'] === 'decrease' && $cartItem->quantity > 1) {
            $cartItem->quantity -= 1;
        }

        $cartItem->save();

        return redirect()->back()->with('success', 'Jumlah produk diperbarui!');
    }

    /**
     * Remove item from cart.
     */
    public function remove($id)
    {
        Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }

    /**
     * Display checkout page with cart items.
     */
    public function checkout()
    {
        $cartItems = Cart::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang Anda kosong!');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->produk->price * $item->quantity;
        });

        return Inertia::render('Cart/Checkout', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }
}
