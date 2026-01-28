<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // جلب كل الأقسام
        $categories = Category::all();
        $products = Product::all();
        // dd($categories);
        return view('Admin.dashboard', compact('categories', 'products'));
    }
}
