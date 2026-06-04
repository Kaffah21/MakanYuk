<div style="font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; color:#0f172a;">
    <h2>Pesanan Anda diterima</h2>
    <p>Terima kasih, pesanan Anda dengan nomor <strong>#{{ $order->id }}</strong> telah diterima dan sedang diproses.</p>

    <h4>Ringkasan:</h4>
    <ul>
        @foreach($order->items as $it)
            <li>{{ $it->menuItem->name }} x {{ $it->quantity }} — Rp {{ number_format($it->price * $it->quantity,0,',','.') }}</li>
        @endforeach
    </ul>

    <p>Total: <strong>Rp {{ number_format($order->total,0,',','.') }}</strong></p>

    <p>Jika ada pertanyaan, balas email ini atau hubungi layanan pelanggan.</p>
</div>
