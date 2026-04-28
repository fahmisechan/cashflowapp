<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kriteria extends Model
{
    protected $table = 'kriteria';
    protected $primaryKey = 'id_kriteria';

    protected $fillable = [
        'nama_kriteria',
        'tipe',
    ];

    public function bobotKriteria(): HasOne
    {
        return $this->hasOne(BobotKriteria::class, 'id_kriteria', 'id_kriteria');
    }

    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'id_kriteria', 'id_kriteria');
    }
}
