<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingLetter extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date', 'diputuskan_pada' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function room() { return $this->belongsTo(Room::class); }
    public function pemutus() { return $this->belongsTo(User::class, 'diputuskan_oleh'); }

    public function warna(): string
    {
        return ['diajukan' => 'warning', 'disetujui' => 'success', 'ditolak' => 'danger'][$this->status] ?? 'secondary';
    }
}
