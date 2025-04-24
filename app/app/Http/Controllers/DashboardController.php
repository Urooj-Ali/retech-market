<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // ✅ Don't forget this

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $products = Product::where('user_id', '!=', $userId)->get();

        return view('dashboard', compact('products')); // ✅ Make sure the view name matches your file
    }
}
