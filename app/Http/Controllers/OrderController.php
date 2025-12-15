<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * Store orders from cart.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'customer_notes' => 'nullable|string',
        ]);

        // Get all cart items for the user
        $cartItems = \App\Models\Cart::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang Anda kosong!');
        }

        // Create orders for each cart item
        $orders = [];
        foreach ($cartItems as $item) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'produk_id' => $item->produk_id,
                'quantity' => $item->quantity,
                'total_price' => $item->produk->price * $item->quantity,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'customer_notes' => $validated['customer_notes'] ?? null,
                'status' => 'pending',
            ]);
            $orders[] = $order;
        }

        // Clear cart after checkout
        \App\Models\Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil dibuat! Total: ' . count($orders) . ' produk.');
    }

    /**
     * Display user's orders.
     */
    public function index()
    {
        $orders = Order::with('produk')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
        ]);
    }

    /**
     * Display order success page.
     */
    public function success($id)
    {
        $order = Order::with('produk')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return Inertia::render('Orders/Success', [
            'order' => $order,
        ]);
    }

    /**
     * Display order detail.
     */
    public function show($id)
    {
        $order = Order::with('produk')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return Inertia::render('Orders/Show', [
            'order' => $order,
        ]);
    }

    /**
     * Display all orders for admin.
     */
    public function adminIndex()
    {
        $orders = Order::with(['produk', 'user'])
            ->latest()
            ->paginate(20);

        return Inertia::render('Dashboard/Orders/Index', [
            'orders' => $orders,
        ]);
    }

    /**
     * Display order detail for admin.
     */
    public function adminShow($id)
    {
        $order = Order::with(['produk', 'user'])
            ->findOrFail($id);

        return Inertia::render('Dashboard/Orders/Show', [
            'order' => $order,
        ]);
    }

    /**
     * Update order status (admin only).
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $validated['status']]);

        return redirect()->back()
            ->with('success', 'Status pesanan berhasil diupdate!');
    }
}
