@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Profile') }}
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Profile Section Heading -->
            <div class="text-center mb-8">
                <h3 class="text-2xl font-semibold text-gray-800">Profile Section</h3>
                <p class="text-gray-600">Manage your profile information and settings</p>
            </div>

            <!-- Top Link Buttons with Icons -->
            <div class="flex justify-between items-center mb-6 space-x-4">
                <!-- View Interested Products Button -->
                <a href="{{ route('interested-items.index') }}" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <!-- Heart (Love) Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21l-1-1C5 15.5 2 12.5 2 9c0-2.5 2-4.5 4-4.5 1.5 0 3 1.5 4 3 1-1.5 2.5-3 4-3 2 0 4 2 4 4.5 0 3.5-3 6.5-9 11z" />
                    </svg>
                    View Interested Products
                </a>

                <!-- View My Listings Button -->
                <a href="{{ route('products.myListings') }}" class="inline-flex items-center px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <!-- Hamburger (Three Bars) Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    View My Listings
                </a>
            </div>


            <!-- Profile Update Section -->
            <div class="p-6 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl space-y-6 mx-auto">
                    @include('profile.partials.update-profile-information-form')

                    <!-- WhatsApp Number Update Form -->
                    <form method="POST" action="{{ route('profile.update-whatsapp') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <label for="whatsapp_number" class="block text-sm font-medium text-gray-700">WhatsApp Number</label>
                            <input id="whatsapp_number" name="whatsapp_number" type="text"
                                   value="{{ old('whatsapp_number', auth()->user()->whatsapp_number) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('whatsapp_number')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex justify-end mt-4">
                            <button type="submit" class="inline-flex items-center px-6 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                Save WhatsApp Number
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <!-- Update Password Section -->
            <div class="p-6 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account Section -->
            <div class="p-6 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl mx-auto">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
@endsection
