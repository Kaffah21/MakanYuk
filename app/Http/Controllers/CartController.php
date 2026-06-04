<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = session()->get('cart', []);
        $items = [];
        $total = 0;
        foreach ($cart as $id => $qty) {
            $menu = MenuItem::find($id);
            if (!$menu) continue;
            $items[] = ['menu' => $menu, 'quantity' => $qty];
            $total += $menu->price * $qty;
        }
        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, $id)
    {
        $qty = max(1, (int) $request->input('quantity', 1));
        $cart = session()->get('cart', []);
        $cart[$id] = ($cart[$id] ?? 0) + $qty;
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Item ditambahkan ke keranjang');
    }

    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back();
    }
}
