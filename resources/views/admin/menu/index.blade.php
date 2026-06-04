<x-app-layout>
<div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
    <div>
        <h1 class="section-title">Kelola Menu</h1>
        <p class="section-subtitle">Tambah, ubah, dan hapus menu dengan tampilan rapi.</p>
    </div>
    <a href="{{ route('admin.menu.create') }}" class="btn-primary">
        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        Menu Baru
    </a>
</div>

<div class="card-soft overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-6 py-4">Nama</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @foreach($items as $item)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-900">{{ $item->name }}</div>
                            <div class="text-sm text-slate-500">{{ $item->slug }}</div>
                        </td>
                        <td class="px-6 py-4 text-slate-700">{{ $item->category?->name ?? '-' }}</td>
                        <td class="px-6 py-4 font-semibold text-slate-900">Rp {{ number_format($item->price,0,',','.') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $item->available ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $item->available ? 'Tersedia' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.menu.edit', $item->id) }}" class="btn-secondary">Edit</a>
                                <form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-100">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $items->links() }}</div>
</x-app-layout>
