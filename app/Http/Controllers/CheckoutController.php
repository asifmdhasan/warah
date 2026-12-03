<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function show(Request $request, CartController $cart)
    {
        $lines = $cart->lines($request);
        if ($lines->isEmpty()) return redirect()->route('cart.index')->with('error', 'Your bag is empty.');
        $subtotal = $lines->sum('line_total');
        $shipping = $subtotal < config('store.free_shipping_threshold') ? config('store.shipping_fee') : 0;
        return view('store.checkout', compact('lines', 'subtotal', 'shipping'));
    }

    public function place(Request $request, CartController $cart)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'], 'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:32'], 'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'], 'postal_code' => ['nullable', 'string', 'max:24'],
            'notes' => ['nullable', 'string', 'max:1000'], 'payment_method' => ['required', Rule::in(['cod'])],
        ]);
        $lines = $cart->lines($request);
        if ($lines->isEmpty()) return redirect()->route('cart.index')->with('error', 'Your bag is empty.');
        $subtotal = $lines->sum('line_total');
        $shipping = $subtotal < config('store.free_shipping_threshold') ? config('store.shipping_fee') : 0;
        try {
            $order = DB::transaction(function () use ($request, $data, $lines, $subtotal, $shipping) {
            $order = Order::create($data + [
                'user_id' => $request->user()?->id,
                'order_number' => 'WRH-'.strtoupper(substr(bin2hex(random_bytes(8)), 0, 10)),
                'status' => 'pending', 'subtotal' => $subtotal, 'shipping_amount' => $shipping, 'total' => $subtotal + $shipping,
            ]);
            foreach ($lines as $line) {
                $product = Product::whereKey($line->product->id)->lockForUpdate()->firstOrFail();
                if (!$product->is_active || $product->stock < $line->quantity) {
                    throw new \RuntimeException('Stock changed while you were checking out. Please review your bag.');
                }
                $product->decrement('stock', $line->quantity);
                $order->items()->create([
                    'product_id' => $product->id, 'product_name' => $product->name, 'product_sku' => $product->sku,
                    'size' => $line->size ?: null, 'quantity' => $line->quantity,
                    'unit_price' => $product->price, 'line_total' => $product->price * $line->quantity,
                ]);
            }
            return $order;
            });
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['cart' => $exception->getMessage()]);
        }
        $request->session()->forget('cart');
        $request->session()->put('last_order_number', $order->order_number);
        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success(Request $request, string $orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();
        abort_unless($request->session()->get('last_order_number') === $orderNumber || $request->user()?->id === $order->user_id, 403);
        return view('store.order-success', compact('order'));
    }
}
