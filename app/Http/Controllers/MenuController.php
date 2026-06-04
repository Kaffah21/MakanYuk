<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('menuItems')->get();
        $items = MenuItem::where('available', true)->with('category')->paginate(12);
        return view('menu.index', compact('categories', 'items'));
    }

    public function show($slug)
    {
        $item = MenuItem::where('slug', $slug)->firstOrFail();
        return view('menu.show', compact('item'));
    }
}
