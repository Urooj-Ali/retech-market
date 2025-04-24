@extends('layouts.app')

@section('content')
    <div class="container py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
                List a New Product
            </h2>

            <div class="bg-white p-6 rounded shadow">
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
                        <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Submit Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
