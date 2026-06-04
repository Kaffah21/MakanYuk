<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $menuCount = MenuItem::count();
        $orderCount = Order::count();
        $categories = Category::count();
        return view('admin.dashboard', compact('menuCount', 'orderCount', 'categories'));
    }

    // basic CRUD for menu items (index, create, store, edit, update, destroy)
    public function menuIndex()
    {
        $items = MenuItem::with('category')->paginate(20);
        return view('admin.menu.index', compact('items'));
    }

    public function menuCreate()
    {
        $categories = Category::all();
        return view('admin.menu.create', compact('categories'));
    }

    public function menuStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menu_items,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'image_file' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url',
            'available' => 'nullable|boolean',
        ]);

        $data['available'] = $request->has('available');

        if ($request->hasFile('image_file')) {
            $data['image'] = $request->file('image_file')->store('menu-images', 'public');
        } else {
            $data['image'] = $data['image_url'] ?? null;
        }

        unset($data['image_file'], $data['image_url']);

        try {
            \Log::info('Creating menu item', ['data' => $data]);
            MenuItem::create($data);
            return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dibuat');
        } catch (\Exception $e) {
            \Log::error('Failed creating menu item', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString(), 'data' => $data]);
            return back()->withInput()->withErrors(['unexpected' => 'Gagal menyimpan menu. Periksa log di storage/logs/laravel.log untuk detail.']);
        }
    }

    public function menuEdit($id)
    {
        $item = MenuItem::findOrFail($id);
        $categories = Category::all();
        return view('admin.menu.edit', compact('item', 'categories'));
    }

    public function menuUpdate(Request $request, $id)
    {
        $item = MenuItem::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menu_items,slug,' . $item->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'image_file' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url',
            'available' => 'nullable|boolean',
        ]);
        $data['available'] = $request->has('available');

        if ($request->hasFile('image_file')) {
            if ($item->image && !str_starts_with($item->image, 'http')) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image_file')->store('menu-images', 'public');
        } elseif ($request->filled('image_url')) {
            $data['image'] = $data['image_url'];
        }

        unset($data['image_file'], $data['image_url']);
        $item->update($data);
        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui');
    }

    public function menuDestroy($id)
    {
        $item = MenuItem::findOrFail($id);
        $item->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus');
    }

    public function categoriesIndex()
    {
        $categories = Category::paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function categoriesCreate()
    {
        return view('admin.categories.create');
    }

    public function categoriesStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
        ]);
        Category::create($data);
        return redirect()->route('admin.categories.index')->with('success', 'Kategori dibuat');
    }

    public function categoriesEdit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function categoriesUpdate(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
        ]);
        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success', 'Kategori diperbarui');
    }

    public function categoriesDestroy($id)
    {
        $cat = Category::findOrFail($id);
        $cat->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori dihapus');
    }
}
