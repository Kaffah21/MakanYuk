<x-app-layout>
<div class="mb-8">
    <h1 class="section-title">Checkout</h1>
    <p class="section-subtitle">Konfirmasi pesanan dan lanjutkan pembayaran mock untuk demo aplikasi.</p>
</div>

<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-7">
        <div class="card-soft p-6">
            <h2 class="text-lg font-semibold text-slate-900">Ringkasan Pesanan</h2>
            <div class="mt-5 space-y-4">
                @foreach($items as $row)
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $row['menu']->name }}</div>
                            <div class="text-sm text-slate-500">Qty {{ $row['quantity'] }}</div>
                        </div>
                        <div class="font-semibold text-slate-900">Rp {{ number_format($row['menu']->price * $row['quantity'],0,',','.') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="lg:col-span-5">
        <div class="card-soft p-6 sticky top-6">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-2xl bg-cyan-50 text-cyan-600">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l2.2 12.5a2 2 0 0 0 2 1.7h8.9a2 2 0 0 0 2-1.6L22 6H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                </span>
                <div>
                    <div class="text-sm font-semibold text-slate-900">Total Pembayaran</div>
                    <div class="text-xs text-slate-500">Metode mock demo</div>
                </div>
            </div>

            <div class="mt-6 rounded-2xl bg-gradient-to-r from-cyan-50 to-emerald-50 px-4 py-5">
                <div class="text-sm text-slate-600">Total akhir</div>
                <div class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Rp {{ number_format($total,0,',','.') }}</div>
            </div>

            <form action="{{ route('checkout.place') }}" method="POST" class="mt-6">@csrf
                <button class="btn-primary w-full justify-center py-3">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                    Bayar Sekarang
                </button>
            </form>
        </div>
    </div>
</div>
</x-app-layout>
