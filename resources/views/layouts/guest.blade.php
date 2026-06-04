<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-b from-white to-sky-50">
            <div>
               
                <body class="font-sans text-slate-900 antialiased">
                    <div class="min-h-screen bg-gradient-to-br from-cyan-50 via-white to-emerald-50">
                        <div class="absolute inset-0 overflow-hidden">
                            <div class="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-cyan-200 opacity-20 blur-3xl"></div>
                            <div class="pointer-events-none absolute -right-32 -bottom-40 h-96 w-96 rounded-full bg-emerald-200 opacity-20 blur-3xl"></div>
                        </div>

                        <div class="relative z-10 flex min-h-screen items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
                            <div class="w-full max-w-xl">
                                <div class="mx-auto rounded-2xl bg-white/95 p-6 shadow-lg ring-1 ring-slate-200">
                                   

                                    {{ $slot }}
                                </div>
                            </div>
                        </div>
                    </div>
