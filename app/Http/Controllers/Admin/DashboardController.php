<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_reviews' => Review::count(),
            'active_products' => Product::where('is_active', true)->count(),
        ];
        
        $recent_products = Product::with('category')
            ->latest()
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact('stats', 'recent_products'));
    }
}