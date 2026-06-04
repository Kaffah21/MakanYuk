<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-slate-900">Masuk ke akun Anda</h1>
            <p class="mt-1 text-sm text-slate-600">Gunakan email & kata sandi untuk mengakses menu dan pesanan.</p>
        </div>

        <x-auth-session-status class="mb-2" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@contoh.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-slate-200 text-cyan-500 shadow-sm focus:ring-cyan-300" name="remember">
                    <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-cyan-600 hover:underline" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif
            </div>

            <div class="pt-2">
                <x-primary-button class="w-full">Masuk</x-primary-button>
            </div>

            <p class="text-center text-sm text-slate-600">Belum punya akun? <a href="{{ route('register') }}" class="text-cyan-600 hover:underline">Daftar</a></p>
        </form>
    </div>
</x-guest-layout>
