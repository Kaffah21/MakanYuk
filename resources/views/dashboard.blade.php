<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="section-title">Dashboard</h2>
                <p class="section-subtitle">Ringkasan performa pesanan dan navigasi cepat.</p>
            </div>
            <a href="{{ route('menu.index') }}" class="btn-primary">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                Lihat Menu
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid gap-4 md:grid-cols-3">
            <div class="card-soft p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Status</p>
                        <h3 class="mt-1 text-2xl font-bold text-slate-900">Aktif</h3>
                    </div>
                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-cyan-50 text-cyan-600">
                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/><path d="M5 8h14"/><path d="M6 18h12"/></svg>
                    </span>
                </div>
            </div>
            <div class="card-soft p-6">
                <p class="text-sm text-slate-500">Panduan</p>
                <p class="mt-1 text-sm text-slate-700">Gunakan menu di atas untuk membuka halaman menu, pesanan, dan admin.</p>
            </div>
            <div class="card-soft p-6">
                <p class="text-sm text-slate-500">Tema</p>
                <p class="mt-1 text-sm text-slate-700">Modern minimalis dengan nuansa biru dan hijau.</p>
            </div>
        </div>
    </div>
</x-app-layout>
