<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featured_products = Product::where('is_active', true)
            ->with('category')
            ->latest()
            ->limit(8)
            ->get();
        
        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->get();
        
        return view('home', compact('featured_products', 'categories'));
    }
    
    public function products()
    {
        $products = Product::where('is_active', true)
            ->with('category')
            ->latest()
            ->paginate(12);
        
        $categories = Category::where('is_active', true)->get();
        
        return view('products', compact('products', 'categories'));
    }
    
    public function productDetail($id)
    {
        $product = Product::with('category', 'reviews')
            ->findOrFail($id);
        
        $related_products = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();
        
        return view('product-detail', compact('product', 'related_products'));
    }
}