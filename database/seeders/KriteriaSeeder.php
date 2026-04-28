<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    /**
     * Kriteria evaluasi SAW untuk kategori pengeluaran.
     *
     * benefit = semakin tinggi nilai semakin baik
     * cost    = semakin rendah nilai semakin baik
     */
    public function run(): void
    {
        $kriteria = [
            ['nama_kriteria' => 'Urgensi', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Risiko Denda', 'tipe' => 'benefit'],
            ['nama_kriteria' => 'Fleksibilitas', 'tipe' => 'cost'],
            ['nama_kriteria' => 'Manfaat Masa Depan', 'tipe' => 'benefit'],
        ];

        foreach ($kriteria as $item) {
            Kriteria::firstOrCreate(
                ['nama_kriteria' => $item['nama_kriteria']],
                ['tipe' => $item['tipe']]
            );
        }
    }
}
