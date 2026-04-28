<?php

namespace Database\Seeders;

use App\Models\BobotKriteria;
use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class BobotKriteriaSeeder extends Seeder
{
    /**
     * Total bobot harus = 1.00
     *
     * Prioritas Kebutuhan : 0.40 (terbesar, menentukan seberapa penting kategori)
     * Urgensi             : 0.35 (seberapa mendesak kategori tersebut)
     * Fleksibilitas       : 0.25 (seberapa bisa dikurangi/dihindari)
     */
    public function run(): void
    {
        $bobotData = [
            '< 5 Juta' => [
                'Urgensi' => 0.45,
                'Risiko Denda' => 0.35,
                'Fleksibilitas' => 0.15,
                'Manfaat Masa Depan' => 0.05,
            ],
            '5 - 10 Juta' => [
                'Urgensi' => 0.35,
                'Risiko Denda' => 0.30,
                'Fleksibilitas' => 0.15,
                'Manfaat Masa Depan' => 0.20,
            ],
            '> 10 Juta' => [
                'Urgensi' => 0.20,
                'Risiko Denda' => 0.20,
                'Fleksibilitas' => 0.20,
                'Manfaat Masa Depan' => 0.40,
            ]
        ];

        foreach ($bobotData as $rentang => $kriterias) {
            foreach ($kriterias as $namaKriteria => $bobot) {
                $kriteria = Kriteria::where('nama_kriteria', $namaKriteria)->first();

                if (!$kriteria) {
                    continue;
                }

                BobotKriteria::updateOrCreate(
                    [
                        'id_kriteria' => $kriteria->id_kriteria,
                        'rentang_pendapatan' => $rentang
                    ],
                    ['bobot' => $bobot]
                );
            }
        }
    }
}
