@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <h2 class="font-semibold text-2xl text-gray-800">My Listings</h2>

        @if ($products->isEmpty())
            <p class="text-gray-500">You haven't added any products yet.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <div class="border p-4 rounded-lg shadow hover:shadow-lg transition">
                        <h4 class="text-lg font-semibold text-gray-800">{{ $product->name }}</h4>
                        <p class="text-gray-600">Category: {{ $product->category }}</p>
                        <p class="text-gray-600">Price: ${{ $product->price }}</p>
                        <p class="text-gray-600 mb-2">{{ $product->description }}</p>

                        <div class="flex justify-between items-center mt-4">
                            {{-- Check if the current product belongs to the logged-in user --}}
                            @if ($product->user_id === auth()->id())
                                {{-- Edit Button --}}
                                <a href="{{ route('products.edit', $product->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded">Edit</a>

                                {{-- Delete Button --}}
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <div class="bg-red-600 text-black p-2 rounded-md">
                                        <button type="submit" class="text-black font-semibold px-4 py-2 rounded-md">
                                            Delete
                                        </button>
                                    </div>
                                </form>



                            @else
                                {{-- Display a message or an alternative UI for other users' products --}}
                                <p class="text-gray-500">You can't edit or delete this product as it doesn't belong to you.</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
