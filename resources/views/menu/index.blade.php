<x-app-layout>
<div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
    <div>
        <h1 class="section-title">Menu pilihan hari ini</h1>
        <p class="section-subtitle">Pilih makanan dan minuman favorit Anda dengan tampilan yang bersih dan modern.</p>
    </div>
    <a href="{{ route('cart.index') }}" class="btn-secondary">
        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l2.2 12.5a2 2 0 0 0 2 1.7h8.9a2 2 0 0 0 2-1.6L22 6H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
        Buka Keranjang
    </a>
</div>

<div class="grid gap-6 lg:grid-cols-12">
    <aside class="lg:col-span-3">
        <div class="card-soft p-6 sticky top-6">
            <div class="mb-4 flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-2xl bg-cyan-50 text-cyan-600">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h10M4 18h7"/></svg>
                </span>
                <div>
                    <div class="text-sm font-semibold text-slate-900">Kategori</div>
                    <div class="text-xs text-slate-500">Filter cepat</div>
                </div>
            </div>
            <ul class="space-y-2">
                @foreach($categories as $cat)
                    <li class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                        <span>{{ $cat->name }}</span>
                        <span class="rounded-full bg-white px-2 py-1 text-xs text-slate-500">{{ $cat->menu_items_count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>

    <div class="lg:col-span-9">
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($items as $item)
                <article class="card-soft overflow-hidden group">
                    <div class="relative h-56 overflow-hidden bg-gradient-to-br from-cyan-100 to-emerald-100">
                        @if($item->image)
                            <img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center text-slate-400">
                                <svg viewBox="0 0 24 24" class="h-16 w-16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 7h18"/><path d="M5 7l1 14h12l1-14"/><path d="M8 7V4h8v3"/></svg>
                            </div>
                        @endif
                        <div class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-cyan-700 shadow-sm">{{ $item->category?->name ?? 'Unggulan' }}</div>
                    </div>
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">{{ $item->name }}</h3>
                                <p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ Str::limit($item->description, 90) }}</p>
                            </div>
                            <span class="rounded-2xl bg-emerald-50 px-3 py-2 text-sm font-bold text-emerald-700">Rp {{ number_format($item->price,0,',','.') }}</span>
                        </div>

                        <div class="mt-5 flex items-center justify-between gap-3">
                            <a href="{{ route('menu.show', $item->slug) }}" class="btn-secondary">Detail</a>
                            <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button class="btn-primary">
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                                    Tambah
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $items->links() }}
        </div>
    </div>
</div>
</x-app-layout>
