@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="text-center mb-6">
            <h2 class="font-semibold text-2xl text-gray-800">
                {{ __('Welcome Back to ReTech Market') }}, {{ Auth::user()->name ?? 'Guest' }}!
            </h2>
        </div>

        <div class="flex justify-center space-x-4 mb-8">
            <a href="{{ route('products.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                List a Product
            </a>

            @auth
                <a href="{{ route('products.myListings') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Your Listings
                </a>
            @else
                <p class="text-red-500">Login to see your listings.</p>
            @endauth
        </div>

        {{-- Listings from Other Users --}}
        <div class="mt-10">
            <h3 class="text-xl font-bold mb-4 text-gray-700">Explore Listings from Other Users</h3>

            @if($products->isEmpty())
                <p class="text-gray-500">No products from other users yet.</p>
            @else
                {{-- Add this class for the grid layout --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <div class="border p-4 rounded-lg shadow hover:shadow-lg transition">
                            {{-- Product Image --}}
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-40 object-cover rounded mb-2">
                            @endif

                            {{-- Product Title --}}
                            <h4 class="text-lg font-semibold text-gray-800">{{ $product->name }}</h4>

                            {{-- Product Category --}}
                            <p class="text-gray-600">Category: {{ $product->category }}</p>

                            {{-- Product Price --}}
                            <p class="text-gray-600">Price: ${{ $product->price }}</p>

                            {{-- User who listed the product --}}
                            <p class="text-gray-600">Listed by: {{ $product->user->name ?? 'Unknown' }}</p>

                            {{-- View Button --}}
                            <div class="flex space-x-2 mt-2">
                                <a href="{{ route('products.show', $product->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                                    View More Details
                                </a>

                                @if (auth()->id() === $product->user_id)
                                    {{-- Edit Button --}}
                                    <a href="{{ route('products.edit', $product->id) }}" class="bg-yellow-500 text-black px-4 py-2 rounded hover:bg-yellow-600">
                                        Edit
                                    </a>

                                    {{-- Delete Form --}}
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-black px-4 py-2 rounded hover:bg-red-600">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
