<x-app-layout>
<div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
    <div>
        <h1 class="section-title">Detail Pesanan #{{ $order->id }}</h1>
        <p class="section-subtitle">Informasi lengkap pesanan dan item yang dibeli.</p>
    </div>
    <div class="rounded-2xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ ucfirst($order->status) }}</div>
</div>

<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-8">
        <div class="card-soft p-6">
            <h2 class="text-lg font-semibold text-slate-900">Daftar Item</h2>
            <div class="mt-5 space-y-3">
                @foreach($order->items as $it)
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $it->menuItem->name }}</div>
                            <div class="text-sm text-slate-500">Qty {{ $it->quantity }}</div>
                        </div>
                        <div class="font-semibold text-slate-900">Rp {{ number_format($it->price * $it->quantity,0,',','.') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="lg:col-span-4">
        <div class="card-soft p-6 sticky top-6">
            <div class="text-sm uppercase tracking-[0.2em] text-slate-400">Total Pesanan</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">Rp {{ number_format($order->total,0,',','.') }}</div>
            <div class="mt-6 rounded-2xl bg-cyan-50 px-4 py-4 text-sm text-cyan-700">
                Pesanan telah dibuat dengan sistem pembayaran mock.
            </div>
            <a href="{{ route('menu.index') }}" class="btn-primary mt-6 w-full justify-center">Pesan Lagi</a>
        </div>
    </div>
</div>
</x-app-layout>
