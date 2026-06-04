<x-app-layout>
<div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
    <div>
        <h1 class="section-title">Keranjang Pesanan</h1>
        <p class="section-subtitle">Cek ulang item sebelum lanjut ke checkout.</p>
    </div>
</div>

@if(count($items) === 0)
    <div class="card-soft p-10 text-center">
        <div class="mx-auto mb-4 grid h-16 w-16 place-items-center rounded-3xl bg-cyan-50 text-cyan-600">
            <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l2.2 12.5a2 2 0 0 0 2 1.7h8.9a2 2 0 0 0 2-1.6L22 6H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-900">Keranjang masih kosong</h3>
        <p class="mt-2 text-sm text-slate-500">Silakan pilih menu dari halaman menu.</p>
        <div class="mt-6">
            <a href="{{ route('menu.index') }}" class="btn-primary">Lihat Menu</a>
        </div>
    </div>
@else
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="card-soft overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4">Menu</th>
                                <th class="px-6 py-4">Qty</th>
                                <th class="px-6 py-4">Harga</th>
                                <th class="px-6 py-4"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($items as $row)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900">{{ $row['menu']->name }}</div>
                                        <div class="text-sm text-slate-500">{{ $row['menu']->category?->name ?? 'Menu' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">{{ $row['quantity'] }}</td>
                                    <td class="px-6 py-4 font-semibold text-slate-900">Rp {{ number_format($row['menu']->price * $row['quantity'],0,',','.') }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('cart.remove', $row['menu']->id) }}" method="POST">@csrf
                                            <button class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-100">
                                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/></svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4">
            <div class="card-soft p-6 sticky top-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                    <div>
                        <div class="text-sm font-semibold text-slate-900">Ringkasan</div>
                        <div class="text-xs text-slate-500">Total akhir pesanan</div>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-4">
                    <span class="text-sm text-slate-600">Total</span>
                    <span class="text-xl font-bold text-slate-900">Rp {{ number_format($total,0,',','.') }}</span>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn-primary mt-6 w-full justify-center">Checkout</a>
                <a href="{{ route('menu.index') }}" class="btn-secondary mt-3 w-full justify-center">Tambah Menu Lain</a>
            </div>
        </div>
    </div>
@endif
</x-app-layout>
