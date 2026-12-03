<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function home()
    {
        return view('store.home', [
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->take(4)->get(),
            'featuredProducts' => Product::with('category')->where('is_active', true)->where('is_featured', true)->latest()->take(4)->get(),
            'products' => Product::with('category')->where('is_active', true)->latest()->take(8)->get(),
        ]);
    }

    public function products(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);
        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
        }
        if ($request->filled('q')) {
            $term = '%'.$request->string('q').'%';
            $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('description', 'like', $term));
        }
        if ($request->input('sort') === 'price-low') $query->orderBy('price');
        elseif ($request->input('sort') === 'price-high') $query->orderByDesc('price');
        else $query->latest();

        return view('store.products', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'selectedCategory' => $request->query('category'),
        ]);
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active, 404);
        return view('store.product', [
            'product' => $product->load('category'),
            'related' => Product::with('category')->where('is_active', true)->where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(4)->get(),
        ]);
    }

    public function accountOrders(Request $request)
    {
        return view('store.account-orders', ['orders' => Order::with('items')->where('user_id', $request->user()->id)->latest()->paginate(10)]);
    }
}
