@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('heading', 'RIWAYAT TRANSAKSI')

@section('content')
@forelse($orders as $order)
    <div class="order-wrap">
        @include('partials.order-card', ['order' => $order])
        <div class="actions">
            <span class="badge {{ $order->status_key }}">{{ $order->status_label }}</span>
            @if($order->menunggu_validasi && $order->process_status === 'menunggu')
                <form method="POST" action="{{ route('user.batal', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn-sm danger">Batalkan</button>
                </form>
            @endif
        </div>
        @if($order->menunggu_validasi)
            <p class="muted" style="text-align:right;margin:6px 0 0">Menunggu admin memvalidasi pembayaranmu.</p>
        @endif
    </div>
@empty
    <p class="muted">Belum ada riwayat pesanan.</p>
@endforelse
@endsection
