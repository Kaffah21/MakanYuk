<x-app-layout>
<div class="mb-8">
    <h1 class="section-title">Pesanan Saya</h1>
    <p class="section-subtitle">Riwayat pesanan Anda dalam tampilan yang bersih dan mudah dipindai.</p>
</div>

<div class="grid gap-4">
    @forelse($orders as $order)
        <div class="card-soft p-5">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex items-start gap-4">
                    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-cyan-50 text-cyan-600">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </div>
                    <div>
                        <div class="text-lg font-semibold text-slate-900">Pesanan #{{ $order->id }}</div>
                        <div class="mt-1 text-sm text-slate-500">Status: <span class="font-semibold text-slate-700">{{ ucfirst($order->status) }}</span></div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <div class="text-xs uppercase tracking-wider text-slate-400">Total</div>
                        <div class="text-lg font-bold text-slate-900">Rp {{ number_format($order->total,0,',','.') }}</div>
                    </div>
                    <a href="{{ route('orders.show', $order->id) }}" class="btn-secondary">Lihat</a>
                </div>
            </div>
        </div>
    @empty
        <div class="card-soft p-10 text-center text-slate-500">Belum ada pesanan.</div>
    @endforelse
</div>
</x-app-layout>
