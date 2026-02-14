@php
    // Definisikan class dasar dan class aktif
    $baseClass = "inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors duration-200";
    $activeClass = "border-indigo-500 text-gray-900";
    $inactiveClass = "border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300";
@endphp

<nav class="bg-white border-b border-gray-200 shadow-sm mb-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex space-x-8 h-16">
            <a href="{{ route('dashboard.index') }}" 
               class="{{ $baseClass }} {{ Route::is('dashboard.*') ? $activeClass : $inactiveClass }}">
                Dashboard
            </a>

            <a href="#" 
               class="{{ $baseClass }} {{ Route::is('profile') ? $activeClass : $inactiveClass }}">
                Profile
            </a>
        </div>
    </div>
</nav>