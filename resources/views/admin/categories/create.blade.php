<x-app-layout>
<div class="mb-8">
    <h1 class="section-title">Tambah Kategori</h1>
    <p class="section-subtitle">Buat kategori baru untuk mengelompokkan menu.</p>
</div>

<div class="card-soft p-6">
    <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-6">
        @csrf
        @include('admin._form')
        <div class="flex flex-wrap gap-3">
            <button class="btn-primary">Simpan Kategori</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
</x-app-layout>
