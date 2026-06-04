<x-app-layout>
<div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
    <div>
        <h1 class="section-title">Admin Dashboard</h1>
        <p class="section-subtitle">Kelola menu, kategori, dan pesanan dari satu tempat.</p>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.menu.create') }}" class="btn-primary">
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
            Menu Baru
        </a>
        <a href="{{ route('admin.categories.create') }}" class="btn-secondary">Tambah Kategori</a>
    </div>
</div>

<div class="grid gap-6 md:grid-cols-3">
    <div class="card-soft p-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-slate-500">Menu Items</div>
                <div class="mt-2 text-3xl font-bold text-slate-900">{{ $menuCount }}</div>
            </div>
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-cyan-50 text-cyan-600">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
            </span>
        </div>
    </div>
    <div class="card-soft p-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-slate-500">Orders</div>
                <div class="mt-2 text-3xl font-bold text-slate-900">{{ $orderCount }}</div>
            </div>
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l2.2 12.5a2 2 0 0 0 2 1.7h8.9a2 2 0 0 0 2-1.6L22 6H6"/></svg>
            </span>
        </div>
    </div>
    <div class="card-soft p-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-slate-500">Categories</div>
                <div class="mt-2 text-3xl font-bold text-slate-900">{{ $categories }}</div>
            </div>
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-sky-50 text-sky-600">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </span>
        </div>
    </div>
</div>
</x-app-layout>
