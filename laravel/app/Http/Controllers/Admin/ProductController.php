<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . uniqid(),
            'price' => $request->price,
            'description' => $request->description,
            'stock' => $request->stock ?? 0,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Thêm sản phẩm thành công');
    }

    public function edit(Product $product) { return view('admin.products.edit', compact('product')); }
    
    public function update(Request $request, Product $product) { 
        // Logic cập nhật sản phẩm
        return redirect()->route('admin.products.index'); 
    }
    
    public function destroy(Product $product) { 
        $product->delete(); 
        return redirect()->route('admin.products.index'); 
    }
}
