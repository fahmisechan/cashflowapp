<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,100..1000&family=Oswald:wght@200..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">


        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body class="bg-gray-50 min-h-screen font-sans antialiased flex">
        @unless(request()->routeIs(['login', 'register', 'onboarding']))
            <!-- Sidebar -->
            <livewire:components.sidebar />
        @endunless

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Header -->
            @if (isset($title))
            <header class="h-16 bg-white border-b border-gray-200 flex items-center px-8 shrink-0">
                <h1 class="text-xl font-semibold text-gray-900 tracking-tight">
                    {{ $title }}
                </h1>
            </header>
            @endif

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-8 flex items-center justify-center">
                {{ $slot }}
            </main>
        </div>

        @livewireScripts
    </body>
</html>
