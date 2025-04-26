@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <h2 class="font-semibold text-2xl text-gray-800">Edit Product</h2>
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block">Product Name</label>
                <input type="text" name="name" id="name" value="{{ $product->name }}" class="w-full px-4 py-2 border rounded" required>
            </div>

            <div class="mb-4">
                <label for="category" class="block">Category</label>
                <input type="text" name="category" id="category" value="{{ $product->category }}" class="w-full px-4 py-2 border rounded" required>
            </div>

            <div class="mb-4">
                <label for="price" class="block">Price</label>
                <input type="number" name="price" id="price" value="{{ $product->price }}" class="w-full px-4 py-2 border rounded" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block">Description</label>
                <textarea name="description" id="description" class="w-full px-4 py-2 border rounded" required>{{ $product->description }}</textarea>
            </div>

            <div class="mb-4">
                <label for="contact_email" class="block">Contact Email</label>
                <input type="email" name="contact_email" id="contact_email" value="{{ $product->contact_email }}" class="w-full px-4 py-2 border rounded" required>
            </div>

            <div class="mb-4">
                <label for="whatsapp" class="block">WhatsApp</label>
                <input type="text" name="whatsapp" id="whatsapp" value="{{ $product->whatsapp }}" class="w-full px-4 py-2 border rounded" required>
            </div>

            <div class="mb-4">
                <label for="image" class="block">Image (optional)</label>
                <input type="file" name="image" id="image" class="w-full px-4 py-2 border rounded">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Product</button>
        </form>
        <div class="flex justify-start mt-6">
            <a href="{{ url()->previous() }}"
               class="inline-block bg-blue-500 text-black font-semibold py-3 px-6 rounded-lg shadow-md hover:bg-blue-600 hover:text-black transition">
                Back
            </a>
        </div>
    </div>
@endsection
