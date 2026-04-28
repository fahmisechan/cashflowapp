<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengeluaranHarian extends Model
{
    protected $table = 'pengeluaran_harian';
    protected $primaryKey = 'id_pengeluaran';

    protected $fillable = [
        'id_user',
        'tanggal',
        'kategori_kecil',
        'jumlah',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
