@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-lg">

            {{-- Product Image --}}
            @if($product->image)
                <div class="mb-6">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-80 object-cover rounded">
                </div>
            @endif

            {{-- Product Information --}}
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
                <p class="text-sm text-gray-500 mb-4">{{ $product->category }}</p>

                <p class="text-lg text-gray-700 mb-4">{{ $product->description }}</p>

                <div class="text-2xl font-semibold text-green-600 mb-6">
                    ${{ number_format($product->price, 2) }}
                </div>
            </div>

            {{-- Contact Details --}}
            <div class="bg-gray-100 p-6 rounded-lg mb-6">
                <h2 class="text-xl font-bold mb-4 text-gray-800">Contact Details</h2>
                <p class="text-gray-700"><strong>Listed by:</strong> {{ $product->user->name ?? 'Unknown Seller' }}</p>
                <p class="text-gray-700"><strong>Email:</strong> {{ $product->contact_email }}</p>
                <p class="text-gray-700"><strong>WhatsApp:</strong> {{ $product->whatsapp }}</p>
            </div>

            {{-- Back Button --}}
            <div class="flex justify-start mt-6">
                <a href="{{ url()->previous() }}"
                   class="inline-block bg-blue-500 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:bg-blue-600 hover:text-black transition">
                    Back
                </a>
            </div>



        </div>
    </div>
@endsection
