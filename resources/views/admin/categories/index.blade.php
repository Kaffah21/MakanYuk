<x-app-layout>
<div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
    <div>
        <h1 class="section-title">Kelola Kategori</h1>
        <p class="section-subtitle">Kelompokkan menu dalam kategori yang bersih dan sederhana.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn-primary">
        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        Kategori Baru
    </a>
</div>

<div class="card-soft overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-6 py-4">Nama</th>
                    <th class="px-6 py-4">Slug</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @foreach($categories as $category)
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-900">{{ $category->name }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $category->slug }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn-secondary">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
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

<div class="mt-6">{{ $categories->links() }}</div>
</x-app-layout>
