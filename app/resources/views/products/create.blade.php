@extends('layouts.app')

@section('content')
    <div class="flex justify-center py-12">  <!-- Changed container to flex for centering -->
        <div class="w-full max-w-xl mx-4 sm:mx-6 lg:mx-8">  <!-- Added horizontal margins -->
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
                List a New Product
            </h2>

            <div class="bg-white p-6 rounded shadow">
                <!-- All your existing form content remains exactly the same -->
                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700">Product Name</label>
                        <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Category</label>
                        <select name="category" class="w-full border rounded px-3 py-2" required>
                            <option value="">Select Category</option>
                            <option value="Smartphone">Smartphone</option>
                            <option value="Smartwatch">Smartwatch</option>
                            <option value="Earbuds">Earbuds</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Price ($)</label>
                        <input type="number" name="price" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Product Image</label>
                        <input type="file" name="image" class="w-full border rounded px-3 py-2" accept="image/*" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Product Description</label>
                        <textarea name="description" class="w-full border rounded px-3 py-2" rows="4" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Contact Email</label>
                        <input type="email" name="contact_email" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">WhatsApp Number</label>
                        <input type="text" name="whatsapp" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mt-6">
                            <button type="submit"
                                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Submit Product
                            </button>
                            <a href="{{ url()->previous() }}"
                               class="text-black hover:text-blue-800 hover:underline">
                                Cancel
                            </a>
                        </div>
                </form>
            </div>
        </div>
    </div>
@endsection
