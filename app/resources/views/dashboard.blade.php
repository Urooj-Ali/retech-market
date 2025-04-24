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
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                        <div class="border p-4 rounded-lg shadow hover:shadow-lg transition">
                            <h4 class="text-lg font-semibold text-gray-800">{{ $product->name }}</h4>
                            <p class="text-gray-600">Category: {{ $product->category }}</p>
                            <p class="text-gray-600">Price: ${{ $product->price }}</p>
                            <p class="text-gray-600 mb-2">{{ $product->description }}</p>

                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-40 object-cover rounded mb-2">
                            @endif

                            <p class="text-sm text-gray-500">Email: {{ $product->contact_email }}</p>
                            <p class="text-sm text-gray-500">WhatsApp: {{ $product->whatsapp }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
