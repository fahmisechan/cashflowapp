<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alternatif extends Model
{
    protected $table = 'alternatif';
    protected $primaryKey = 'id_alternatif';

    protected $fillable = [
        'nama_alternatif',
    ];

    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'id_alternatif', 'id_alternatif');
    }

    public function hasilSaw(): HasMany
    {
        return $this->hasMany(HasilSaw::class, 'id_alternatif', 'id_alternatif');
    }
}
