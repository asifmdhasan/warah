<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(), 'categoryCount' => Category::count(),
            'orderCount' => Order::count(), 'pendingOrders' => Order::where('status', 'pending')->count(),
            'revenue' => Order::whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])->sum('total'),
            'recentOrders' => Order::latest()->take(8)->get(),
        ]);
    }

    public function categories()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('products')->orderBy('sort_order')->paginate(20)]);
    }

    public function categoryStore(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'slug' => ['nullable', 'string', 'max:140', 'alpha_dash', 'unique:categories,slug'], 'description' => ['nullable', 'string', 'max:2000'], 'sort_order' => ['nullable', 'integer', 'min:0'], 'is_active' => ['nullable', 'boolean'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']]);
        $data['slug'] = $data['slug'] ?: str($data['name'])->slug()->toString();
        if (Category::where('slug', $data['slug'])->exists()) return back()->withErrors(['slug' => 'That category URL is already in use.'])->withInput();
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('categories', 'public');
        $data['is_active'] = $request->boolean('is_active');
        Category::create($data);
        return back()->with('success', 'Category created.');
    }

    public function categoryUpdate(Request $request, Category $category)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'slug' => ['required', 'string', 'max:140', 'alpha_dash', Rule::unique('categories')->ignore($category->id)], 'description' => ['nullable', 'string', 'max:2000'], 'sort_order' => ['nullable', 'integer', 'min:0'], 'is_active' => ['nullable', 'boolean'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']]);
        if ($request->hasFile('image')) {
            if ($category->image && !str_starts_with($category->image, 'http')) Storage::disk('public')->delete($category->image);
            $data['image'] = $request->file('image')->store('categories', 'public');
        }
        $data['is_active'] = $request->boolean('is_active');
        $category->update($data);
        return back()->with('success', 'Category updated.');
    }

    public function categoryDestroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted. Products have been kept without a category.');
    }

    public function products(Request $request)
    {
        $query = Product::with('category')->latest();
        if ($request->filled('q')) $query->where('name', 'like', '%'.$request->string('q').'%');
        return view('admin.products.index', ['products' => $query->paginate(20)->withQueryString()]);
    }

    public function productCreate()
    {
        return view('admin.products.form', ['product' => new Product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function productStore(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $data['slug'] ?: str($data['name'])->slug()->toString();
        if (Product::where('slug', $data['slug'])->exists()) return back()->withErrors(['slug' => 'That product URL is already in use.'])->withInput();
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('products', 'public');
        $data['sizes'] = $this->parseSizes($data['sizes'] ?? null);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function productEdit(Product $product)
    {
        return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function productUpdate(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product);
        $data['slug'] = $data['slug'] ?: str($data['name'])->slug();
        if (Product::where('slug', $data['slug'])->where('id', '!=', $product->id)->exists()) return back()->withErrors(['slug' => 'That product URL is already in use.'])->withInput();
        if ($request->hasFile('image')) {
            if ($product->image && !str_starts_with($product->image, 'http')) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $data['sizes'] = $this->parseSizes($data['sizes'] ?? null);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function productDestroy(Product $product)
    {
        if ($product->image && !str_starts_with($product->image, 'http')) Storage::disk('public')->delete($product->image);
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }

    public function orders(Request $request)
    {
        $query = Order::latest();
        if ($request->filled('status')) $query->where('status', $request->string('status'));
        return view('admin.orders.index', ['orders' => $query->paginate(20)->withQueryString()]);
    }

    public function orderShow(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items')]);
    }

    public function orderUpdate(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'])]]);
        $order->update($data);
        return back()->with('success', 'Order status updated.');
    }

    public function appointments()
    {
        return view('admin.appointments.index', ['appointments' => Appointment::latest()->paginate(20)]);
    }

    public function appointmentUpdate(Request $request, Appointment $appointment)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['new', 'contacted', 'booked', 'completed', 'cancelled'])]]);
        $appointment->update($data);
        return back()->with('success', 'Appointment updated.');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:categories,id'], 'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:190', 'alpha_dash', Rule::unique('products')->ignore($product?->id)],
            'sku' => ['nullable', 'string', 'max:80', Rule::unique('products')->ignore($product?->id)], 'description' => ['nullable', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'], 'compare_at_price' => ['nullable', 'numeric', 'gte:price'],
            'stock' => ['required', 'integer', 'min:0', 'max:999999'], 'sizes' => ['nullable', 'string', 'max:200'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function parseSizes(?string $sizes): ?array
    {
        $parsed = collect(explode(',', $sizes ?? ''))->map(fn ($size) => trim($size))->filter()->unique()->values()->all();
        return $parsed ?: null;
    }
}
