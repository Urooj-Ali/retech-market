<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class InterestedItemController extends Controller
{
    public function index()
    {
        $interestedProducts = auth()->user()
            ->interestedProducts()
            ->with('user') // Eager load owner info
            ->paginate(12);

        return view('interested-items.index', compact('interestedProducts'));
    }

    public function store(Product $product)
    {
        auth()->user()->interestedProducts()->syncWithoutDetaching([$product->id]);

        return response()->json(['success' => true]);
    }

    public function destroy(Product $product)
    {
        auth()->user()->interestedProducts()->detach($product->id);

        return response()->json(['success' => true]);
    }
}
