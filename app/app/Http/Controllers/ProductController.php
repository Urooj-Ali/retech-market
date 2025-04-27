<?php

namespace App\Http\Controllers;

use App\Models\Product; // Import the Product model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{

    public function create()
    {
        return view('products.create');
    }


    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'contact_email' => 'required|email',
            'whatsapp' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Image validation, optional
        ]);

        // Handle image upload (only if a file is uploaded)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('product_images', 'public');
        }

        // Check if the user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to list a product.');
        }

        // Create the product entry in the database, associating it with the logged-in user
        Product::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'contact_email' => $validated['contact_email'],
            'whatsapp' => $validated['whatsapp'],
            'image' => $imagePath,
            'user_id' => auth()->id(), // ← This line must be here
        ]);

        // Redirect back with a success message
        return redirect()->route('products.myListings')->with('success', 'Your product has been listed successfully!');
    }

    // Show all products (WITH SEARCH FUNCTIONALITY)
    public function index(Request $request)
    {
        $userId = auth()->id(); // Get logged-in user's ID

        $query = Product::where('user_id', '!=', $userId); // Only fetch products NOT created by the current user

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->get(); // Optionally sort newest first

        return view('dashboard', compact('products'));
    }

    // Show the form to edit a product
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        // Check if the product belongs to the authenticated user
        if ($product->user_id !== auth()->id()) {
            return redirect()->route('dashboard')->with('error', 'You can only edit your own products.');
        }

        return view('products.edit', compact('product'));
    }

    // Update the product in the database
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Check if the product belongs to the authenticated user
        if ($product->user_id !== auth()->id()) {
            return redirect()->route('dashboard')->with('error', 'You can only update your own products.');
        }

        // Validate the incoming request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'contact_email' => 'required|email',
            'whatsapp' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle image upload if a new image is provided
        $imagePath = $product->image;  // Keep the old image path if no new image is uploaded
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('product_images', 'public');
        }

        // Update the product
        $product->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'contact_email' => $validated['contact_email'],
            'whatsapp' => $validated['whatsapp'],
            'image' => $imagePath,
        ]);

        return redirect()->route('products.myListings')->with('success', 'Product updated successfully!');
    }

    // Delete a product from the database
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Ensure that only the owner of the product can delete it
        if ($product->user_id === auth()->id()) {
            $product->delete();
            return redirect()->route('products.myListings')->with('success', 'Product deleted successfully.');
        }

        return redirect()->route('products.myListings')->with('error', 'You are not authorized to delete this product.');
    }

    // Show user's product listings
    public function myListings()
    {
        $userId = auth()->id();
        $products = Product::where('user_id', $userId)->get();
        return view('products.my_listings', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }
}
