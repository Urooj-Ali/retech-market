<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PATCH')

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
        <input id="name" name="name" type="text"
               value="{{ old('name', auth()->user()->name) }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('name')
        <span class="text-red-500 text-xs">{{ $message }}</span>
        @enderror
    </div>

    <div class="mt-4">
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input id="email" name="email" type="email"
               value="{{ old('email', auth()->user()->email) }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('email')
        <span class="text-red-500 text-xs">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex justify-end mt-4">
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700">
            Save Profile
        </button>
    </div>
</form>
