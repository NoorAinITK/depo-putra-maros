<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class StokController extends Controller
{
    // READ: antrian galon hari ini
    public function index()
    {
        $orders = Order::hariIni()->get();

        return view('admin.stok', [
            'terisi' => $orders->where('process_status', 'terisi')->sum('qty'),
            'diproses' => $orders->where('process_status', 'diproses')->sum('qty'),
            'menunggu' => $orders->where('process_status', 'menunggu')->sum('qty'),
            'selesai' => $orders->where('process_status', 'selesai')->sum('qty'),
            'total' => $orders->sum('qty'),
            'antrian' => $orders->where('process_status', '!=', 'selesai')->sortBy('waktu')->values(),
        ]);
    }

    // UPDATE: validasi pembayaran (admin memastikan pelanggan sudah bayar)
    public function validasi(Order $order)
    {
        $order->update(['payment_status' => 'lunas']);

        return back()->with('success', 'Pembayaran '.$order->customer_name.' divalidasi.');
    }

    // UPDATE: geser status satu langkah (pesanan online harus sudah divalidasi)
    public function update(Order $order)
    {
        if ($order->menunggu_validasi) {
            return back()->withErrors(['status' => 'Validasi pembayaran dulu sebelum mengubah status.']);
        }

        if ($berikut = $order->status_berikut) {
            $order->update(['process_status' => $berikut]);
        }

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
