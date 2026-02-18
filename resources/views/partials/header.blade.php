<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Stream</title>

    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="{{ asset('css/laravel.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="https://cdn.brandfetch.io/ide68-31CH/w/346/h/346/theme/dark/icon.jpeg?c=1dxbfHSJFAPEGdCLU4o5B">


</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-black min-h-screen">

<header class="bg-gray-900 bg-opacity-80 backdrop-blur-sm border-b border-gray-700 sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between">

        <div class="flex items-center space-x-3">
                <img 
                    src="https://cdn.brandfetch.io/ide68-31CH/w/346/h/346/theme/dark/icon.jpeg?c=1dxbfHSJFAPEGdCLU4o5B"
                    alt="Logo"
                    class="w-10 h-10 object-cover rounded-lg"
                >
            <h1 class="text-2xl font-bold text-white">LaravelStream</h1>
        </div>

        <nav class="hidden md:flex items-center space-x-6">
            <a href="{{ route('welcome') }}"          class="text-gray-300 hover:text-white transition">{{ __('app.home') }}</a>
            <a href="{{ route('favorites.index') }}" class="text-gray-300 hover:text-white transition">{{ __('app.favorites') }}</a>
        </nav>

        <div class="flex items-center space-x-4">

            @php
                $locale = app()->getLocale();
                $nextLocale = $locale === 'en' ? 'id' : 'en';
            @endphp

            <a href="{{ route('lang.switch', $nextLocale) }}"
            class="relative inline-flex items-center w-20 h-9 bg-gray-700 rounded-full p-1 transition">

                <span class="absolute left-3 text-xs font-bold
                    {{ $locale === 'en' ? 'text-white' : 'text-gray-400' }}">
                    ID
                </span>

                <span class="absolute right-3 text-xs font-bold
                    {{ $locale === 'id' ? 'text-white' : 'text-gray-400' }}">
                    EN
                </span>

                <span class="w-7 h-7 bg-purple-500 rounded-full shadow transform transition duration-300
                    {{ $locale === 'en' ? 'translate-x-0' : 'translate-x-11' }}">
                </span>
            </a>

            <div class="relative">
                <!-- Avatar -->
                <div 
                    class="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center cursor-pointer"
                    onclick="document.getElementById('dropdown').classList.toggle('hidden')">
                    
                    <img src="https://img.icons8.com/?size=100&id=14736&format=png&color=000000" alt="" class="w-5 h-5 object-contain">
                </div>

                <div id="dropdown" class="hidden absolute right-0 mt-2 w-40 bg-white rounded-lg shadow border overflow-hidden">
                    <a href="{{ route('logout') }}"
                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                </div>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>

        </div>

    </div>
</header>