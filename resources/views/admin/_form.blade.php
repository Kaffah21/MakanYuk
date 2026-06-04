@php
    $isEdit = isset($item) || isset($category);
@endphp

<div class="space-y-5">
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700">Nama</label>
        <input name="name" value="{{ old('name', $item->name ?? $category->name ?? '') }}" class="input-modern" placeholder="Contoh: Nasi Goreng" />
        @error('name')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700">Slug</label>
        <input name="slug" value="{{ old('slug', $item->slug ?? $category->slug ?? '') }}" class="input-modern" placeholder="contoh-slug" />
        @error('slug')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    @isset($categories)
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700">Kategori</label>
        <select name="category_id" class="input-modern">
            <option value="">- Pilih Kategori -</option>
            @foreach($categories as $categoryOption)
                <option value="{{ $categoryOption->id }}" @selected(old('category_id', $item->category_id ?? '') == $categoryOption->id)>
                    {{ $categoryOption->name }}
                </option>
            @endforeach
        </select>
    </div>
    @endisset

    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700">Deskripsi</label>
        <textarea name="description" rows="4" class="input-modern" placeholder="Deskripsi singkat">{{ old('description', $item->description ?? $category->description ?? '') }}</textarea>
    </div>

    @unless(isset($category))
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700">Harga</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $item->price ?? '') }}" class="input-modern" placeholder="25000" />
        @error('price')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700">Upload Gambar</label>
        <input type="file" name="image_file" accept="image/*" class="input-modern py-2" />
        @if(!empty($item->image))
            <div class="mt-3 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                <img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset('storage/' . $item->image) }}" alt="{{ $item->name ?? 'Preview' }}" class="h-40 w-full object-cover">
            </div>
        @endif
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700">Atau URL Gambar</label>
        <input name="image_url" value="{{ old('image_url', $item->image ?? '') }}" class="input-modern" placeholder="https://..." />
    </div>

    <label class="inline-flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
        <input type="checkbox" name="available" class="h-4 w-4 rounded border-slate-300 text-cyan-600 focus:ring-cyan-500" @checked(old('available', $item->available ?? true))>
        <span class="text-sm text-slate-700">Tersedia</span>
    </label>
    @endunless
</div>
