<x-app-layout>
<div class="mb-8">
    <h1 class="section-title">Edit Kategori</h1>
    <p class="section-subtitle">Ubah nama atau slug kategori yang sudah ada.</p>
</div>

<div class="card-soft p-6">
    <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin._form', ['category' => $category])
        <div class="flex flex-wrap gap-3">
            <button class="btn-primary">Perbarui Kategori</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
</x-app-layout>
