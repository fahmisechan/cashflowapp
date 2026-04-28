<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilSaw extends Model
{
    protected $table = 'hasil_saw';
    protected $primaryKey = 'id_hasil';

    protected $fillable = [
        'id_user',
        'id_alternatif',
        'nilai_preferensi',
        'ranking',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class, 'id_alternatif', 'id_alternatif');
    }
}
