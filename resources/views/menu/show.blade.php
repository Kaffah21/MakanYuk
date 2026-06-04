<x-app-layout>
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-5">
        <div class="card-soft overflow-hidden">
            <div class="relative aspect-[4/3] bg-gradient-to-br from-cyan-100 to-emerald-100">
                @if($item->image)
                    <img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="h-full w-full object-cover">
                @else
                    <div class="flex h-full items-center justify-center text-slate-400">
                        <svg viewBox="0 0 24 24" class="h-20 w-20" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 7h18"/><path d="M5 7l1 14h12l1-14"/><path d="M8 7V4h8v3"/></svg>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="lg:col-span-7">
        <div class="card-soft p-8">
            <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-cyan-50 px-3 py-1 text-xs font-semibold text-cyan-700">
                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20"/></svg>
                {{ $item->category?->name ?? 'Menu' }}
            </div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">{{ $item->name }}</h1>
            <p class="mt-3 text-base leading-7 text-slate-600">{{ $item->description }}</p>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <div class="rounded-2xl bg-emerald-50 px-4 py-3 text-lg font-bold text-emerald-700">Rp {{ number_format($item->price,0,',','.') }}</div>
                <form action="{{ route('cart.add', $item->id) }}" method="POST" class="flex items-center gap-3">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" class="input-modern w-24" />
                    <button class="btn-primary">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                        Pesan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
