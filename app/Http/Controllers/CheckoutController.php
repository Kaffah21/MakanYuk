<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlaced;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Keranjang kosong');
        }
        $items = [];
        $total = 0;
        foreach ($cart as $id => $qty) {
            $menu = MenuItem::find($id);
            if (!$menu) continue;
            $items[] = ['menu' => $menu, 'quantity' => $qty];
            $total += $menu->price * $qty;
        }
        return view('checkout.index', compact('items', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Keranjang kosong');
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'status' => 'pending',
            'total' => 0,
        ]);

        $total = 0;
        foreach ($cart as $id => $qty) {
            $menu = MenuItem::find($id);
            if (!$menu) continue;
            $price = $menu->price;
            $order->items()->create([
                'menu_item_id' => $menu->id,
                'quantity' => $qty,
                'price' => $price,
            ]);
            $total += $price * $qty;
        }

        $order->update(['total' => $total]);
        session()->forget('cart');

        // mock payment success
        $order->update(['status' => 'processing']);

        // send confirmation email if user is logged in
        if (Auth::check()) {
            try {
                Mail::to(Auth::user()->email)->send(new OrderPlaced($order));
            } catch (\Exception $e) {
                // ignore mail failures for now
            }
        }

        return redirect()->route('orders.show', $order->id)->with('success', 'Pesanan berhasil dibuat');
    }
}
