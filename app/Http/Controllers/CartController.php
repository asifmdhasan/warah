<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $lines = $this->lines($request);
        $subtotal = $lines->sum('line_total');
        $shipping = $subtotal > 0 && $subtotal < config('store.free_shipping_threshold') ? config('store.shipping_fee') : 0;
        return view('store.cart', compact('lines', 'subtotal', 'shipping'));
    }

    public function add(Request $request)
    {
        $data = $request->validate(['product_id' => ['required', 'integer', 'exists:products,id'], 'quantity' => ['required', 'integer', 'min:1', 'max:20'], 'size' => ['nullable', 'string', 'max:24']]);
        $product = Product::where('is_active', true)->findOrFail($data['product_id']);
        abort_if($product->stock < 1, 422, 'This item is currently out of stock.');
        $size = trim($data['size'] ?? '');
        if ($product->sizes) abort_unless(in_array($size, $product->sizes, true), 422, 'Please choose a valid size.');
        $key = $this->key($product->id, $size);
        $cart = $request->session()->get('cart', []);
        $cart[$key] = min($product->stock, (int) ($cart[$key] ?? 0) + $data['quantity']);
        $request->session()->put('cart', $cart);
        return back()->with('success', $product->name.' added to your bag.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:20'], 'size' => ['nullable', 'string', 'max:24']]);
        $key = $this->key($product->id, trim($data['size'] ?? ''));
        $cart = $request->session()->get('cart', []);
        if ($data['quantity'] === 0) unset($cart[$key]);
        else $cart[$key] = min($product->stock, $data['quantity']);
        $request->session()->put('cart', $cart);
        return redirect()->route('cart.index');
    }

    public function remove(Request $request, Product $product)
    {
        $size = (string) $request->input('size', '');
        $cart = $request->session()->get('cart', []);
        unset($cart[$this->key($product->id, $size)]);
        $request->session()->put('cart', $cart);
        return redirect()->route('cart.index');
    }

    public function lines(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        return collect($cart)->map(function ($quantity, $key) {
            [$id, $size] = array_pad(explode('|', $key, 2), 2, '');
            $product = Product::with('category')->where('is_active', true)->find($id);
            if (!$product) return null;
            $quantity = min((int) $quantity, $product->stock);
            if ($quantity < 1) return null;
            return (object) ['key' => $key, 'product' => $product, 'size' => $size, 'quantity' => $quantity, 'line_total' => $product->price * $quantity];
        })->filter()->values();
    }

    private function key(int $productId, string $size): string
    {
        return $productId.'|'.$size;
    }
}
