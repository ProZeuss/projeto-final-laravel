<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Seller Dashboard</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts e Estilos com Vite -->
        @vite(['resources/js/app.js'])
        
    </head>
    <body class="font-sans antialiased bg-light">
        <div class="seller-layout bg-light">
            
            @include('layouts.partials.seller-navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="page-header">
                    <div class="container py-4">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="page-content container">
                {{ $slot }}
            </main>
        </div>
        
        @stack('scripts')
    </body>
</html>
