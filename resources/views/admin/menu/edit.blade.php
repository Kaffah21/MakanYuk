<x-app-layout>
<div class="mb-8">
    <h1 class="section-title">Edit Menu</h1>
    <p class="section-subtitle">Perbarui informasi menu yang sudah ada.</p>
</div>

<div class="card-soft p-6">
    <form method="POST" action="{{ route('admin.menu.update', $item->id) }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin._form', ['item' => $item, 'categories' => $categories])
        <div class="flex flex-wrap gap-3">
            <button class="btn-primary">Perbarui Menu</button>
            <a href="{{ route('admin.menu.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
</x-app-layout>
