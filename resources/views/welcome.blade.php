<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Food Order') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans app-shell">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between rounded-3xl border border-white/70 bg-white/75 px-5 py-4 backdrop-blur-xl shadow-sm">
            <a href="{{ route('menu.index') }}" class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-cyan-500 to-emerald-500 text-white shadow-lg shadow-cyan-500/30 overflow-hidden">
                    <img src="{{ asset('assets/MakanYuk.png') }}" alt="MakanYu" class="h-8 w-8 object-contain" />
                </span>
                <div>
                    <div class="text-sm font-semibold text-slate-500">MakanYu</div>
                    <div class="text-base font-bold text-slate-900">Modern ordering app</div>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="btn-secondary">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
                @endif
            </div>
        </div>
    </div>

    <main class="mx-auto grid max-w-7xl gap-8 px-4 pb-16 pt-4 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-12">
        <section class="lg:col-span-7">
            <div class="inline-flex items-center gap-2 rounded-full border border-cyan-200 bg-white/80 px-4 py-2 text-sm font-medium text-cyan-700 shadow-sm backdrop-blur">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Pesan makanan dan minuman dengan cepat, rapi, dan nyaman
            </div>

            <h1 class="mt-6 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                Aplikasi pemesanan
                <span class="bg-gradient-to-r from-cyan-600 to-emerald-600 bg-clip-text text-transparent">makanan & minuman</span>
                yang modern dan minimalis.
            </h1>

            <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                Dibangun dengan Laravel, Breeze, dan Tailwind. Desainnya bersih, responsif, serta siap untuk demo katalog menu, keranjang, checkout mock, dan dashboard admin.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('menu.index') }}" class="btn-primary px-6 py-3 text-base">Mulai Pesan</a>
                <a href="{{ route('login') }}" class="btn-secondary px-6 py-3 text-base">Masuk ke Dashboard</a>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-3">
                <div class="card-soft p-5">
                    <div class="text-2xl font-bold text-slate-900">12+</div>
                    <div class="mt-1 text-sm text-slate-500">Menu siap tampil</div>
                </div>
                <div class="card-soft p-5">
                    <div class="text-2xl font-bold text-slate-900">1 klik</div>
                    <div class="mt-1 text-sm text-slate-500">Tambah ke keranjang</div>
                </div>
                <div class="card-soft p-5">
                    <div class="text-2xl font-bold text-slate-900">Mock</div>
                    <div class="mt-1 text-sm text-slate-500">Pembayaran demo</div>
                </div>
            </div>
        </section>

        <aside class="lg:col-span-5">
            <div class="card-soft overflow-hidden p-6">
                <div class="rounded-3xl bg-gradient-to-br from-cyan-500 via-sky-500 to-emerald-500 p-6 text-white shadow-lg shadow-cyan-500/20">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm/6 text-white/80">Preview tampilan</p>
                            <h2 class="mt-1 text-2xl font-semibold">Menu card</h2>
                        </div>
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white/15">
                            <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16"/><path d="M5 7l1 14h12l1-14"/><path d="M8 7V4h8v3"/></svg>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-white/10 p-4 backdrop-blur">
                            <div class="text-sm text-white/80">Kategori</div>
                            <div class="mt-1 text-lg font-semibold">Makanan</div>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 backdrop-blur">
                            <div class="text-sm text-white/80">Status</div>
                            <div class="mt-1 text-lg font-semibold">Tersedia</div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-sm font-medium text-slate-500">Fitur</div>
                        <ul class="mt-3 space-y-2 text-sm text-slate-700">
                            <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-cyan-500"></span> Menu modern</li>
                            <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Keranjang & checkout</li>
                            <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-sky-500"></span> Admin dashboard</li>
                        </ul>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-sm font-medium text-slate-500">Teknologi</div>
                        <ul class="mt-3 space-y-2 text-sm text-slate-700">
                            <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-cyan-500"></span> Laravel Breeze</li>
                            <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Tailwind CSS</li>
                            <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-sky-500"></span> Blade templates</li>
                        </ul>
                    </div>
                </div>
            </div>
        </aside>
    </main>
</body>
</html>
