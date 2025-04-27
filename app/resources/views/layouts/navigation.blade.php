<nav x-data="{ open: false }" class="w-full bg-gradient-to-r from-blue-200 to-green-200 border-b border-gray-100 rounded-lg shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="w-full max-w-screen-xl mx-auto px-0 sm:px-0 lg:px-0 py-6"> <!-- Reduced py-8 to py-6 for smaller height -->
        <div class="flex justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start">
                <!-- Logo and Navigation Buttons -->
                <div class="shrink-0 flex items-center mb-4">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                    <span class="text-lg font-bold text-gray-800 mt-4">ReTech Market</span>
                </div>
            </div>

            <!-- Right Side (Links grouped closer) -->
            <div class="flex items-center space-x-4"> <!-- Reduced space-x-6 to space-x-4 for closer buttons -->
                <!-- Interested Items Link -->
                <a href="{{ route('interested-items.index') }}" class="text-gray-900 hover:text-black px-4 py-2 rounded-md text-lg transition duration-300 ease-in-out transform hover:scale-105">
                    Interested Items
                </a>

                <!-- Contact Us Link -->
                <a href="{{ route('contact') }}" class="text-gray-900 hover:text-black px-4 py-2 rounded-md text-lg transition duration-300 ease-in-out transform hover:scale-105">
                    Contact Us
                </a>

                <!-- Dashboard Link -->
                <a href="{{ route('dashboard') }}" class="text-gray-900 hover:text-black px-4 py-2 rounded-md text-lg transition duration-300 ease-in-out transform hover:scale-105">
                    Dashboard
                </a>

                <!-- Settings Dropdown (Profile) -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                                 onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden py-4">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                                           onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
