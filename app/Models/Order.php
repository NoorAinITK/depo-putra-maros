<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'customer_name', 'source', 'order_type', 'qty', 'price', 'total',
        'service_method', 'payment_method', 'payment_status', 'process_status', 'scheduled_at',
    ];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Order::hariIni() -> pesanan yang jadwalnya (atau dibuatnya) hari ini
    public function scopeHariIni(Builder $query): Builder
    {
        return $query->where(function ($w) {
            $w->whereDate('scheduled_at', today())
              ->orWhere(fn ($x) => $x->whereNull('scheduled_at')->whereDate('created_at', today()));
        });
    }

    // Pesanan online yang pembayarannya belum divalidasi admin
    public function getMenungguValidasiAttribute(): bool
    {
        return $this->source === 'online' && $this->payment_status === 'belum';
    }

    // Kunci status untuk warna badge: belum | dibayar | diproses | terisi | selesai | menunggu
    public function getStatusKeyAttribute(): string
    {
        if ($this->menunggu_validasi) {
            return 'belum';
        }

        if ($this->source === 'online' && $this->process_status === 'menunggu') {
            return 'dibayar';
        }

        return $this->process_status;
    }

    // Teks status yang dilihat pengguna & admin
    public function getStatusLabelAttribute(): string
    {
        if ($this->source === 'online') {
            return match (true) {
                $this->menunggu_validasi => 'Belum bayar',
                $this->process_status === 'menunggu' => 'Sudah bayar',
                $this->process_status === 'diproses' => 'Disiapkan',
                default => 'Selesai',
            };
        }

        return ucfirst($this->process_status);
    }

    // Langkah proses berikutnya. Kasir: menunggu>diproses>terisi>selesai.
    // Online langsung: sudah bayar>dikirim. Online terjadwal: sudah bayar>disiapkan>dikirim.
    public function getStatusBerikutAttribute(): ?string
    {
        if ($this->source === 'kasir') {
            return ['menunggu' => 'diproses', 'diproses' => 'terisi', 'terisi' => 'selesai'][$this->process_status] ?? null;
        }

        if ($this->menunggu_validasi) {
            return null; // harus divalidasi dulu
        }

        return match ($this->process_status) {
            'menunggu' => $this->order_type === 'terjadwal' ? 'diproses' : 'selesai',
            'diproses' => 'selesai',
            default => null,
        };
    }

    // Tulisan tombol untuk langkah berikutnya di halaman Stok Galon
    public function getAksiLabelAttribute(): ?string
    {
        return match ($this->status_berikut) {
            'diproses' => $this->source === 'online' ? 'Siapkan' : 'Proses',
            'terisi' => 'Tandai Terisi',
            'selesai' => match (true) {
                $this->source === 'kasir' => 'Selesai (Diambil)',
                $this->service_method === 'delivery' => 'Tandai Dikirim',
                default => 'Tandai Diambil',
            },
            default => null,
        };
    }

    // $order->waktu -> jam ambil kalau ada, kalau tidak jam dibuat
    public function getWaktuAttribute()
    {
        return $this->scheduled_at ?? $this->created_at;
    }
}
