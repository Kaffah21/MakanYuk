<x-app-layout>
<div class="mb-8">
    <h1 class="section-title">Tambah Menu Baru</h1>
    <p class="section-subtitle">Isi detail menu untuk ditampilkan ke pelanggan.</p>
</div>

<div class="card-soft p-6">
    <form method="POST" action="{{ route('admin.menu.store') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @include('admin._form', ['categories' => $categories])
        <div class="flex flex-wrap gap-3">
            <button class="btn-primary">Simpan Menu</button>
            <a href="{{ route('admin.menu.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
</x-app-layout>
