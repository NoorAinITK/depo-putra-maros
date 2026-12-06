@extends('layouts.app')
@section('title', 'Pemesanan Berhasil')

@section('content')
<div class="success-page">
    <div style="display:flex;flex-direction:column;align-items:center">
        <div class="check">✓</div>
        <h2 style="font-size:24px;margin-top:40px">Pesanan Masuk!</h2>
        <p style="margin:10px 0 0">Pesananmu sudah kami terima. Status berubah setelah admin memvalidasi pembayaranmu. Pantau di Riwayat.</p>
    </div>
    <div style="width:100%">
        <a class="btn primary" href="{{ route('user.riwayat') }}" style="margin-bottom:10px">Lihat Riwayat</a>
        <a class="btn outline" style="border-radius:16px;padding:15px" href="{{ route('user.beranda') }}">Kembali ke Beranda</a>
    </div>
</div>
@endsection
