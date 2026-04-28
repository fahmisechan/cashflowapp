<?php

namespace Database\Seeders;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\User;
use App\Models\HasilSaw;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlternatifDanHasilSawSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Insert Alternatif
        $alternatifList = [
            'Kebutuhan Pokok', 'Tagihan', 'Cicilan', 'Transportasi', 'Tabungan', 'Hiburan'
        ];
        
        foreach ($alternatifList as $nama) {
            Alternatif::firstOrCreate(['nama_alternatif' => $nama]);
        }

        // 2. Pastikan ada User untuk dummy hasil SAW
        $user = User::firstOrCreate(
            ['email' => 'dummy@example.com'],
            [
                'nama' => 'Dummy User', 
                'password' => bcrypt('password'), 
                'role' => 'user',
                'pendapatan_bulanan' => 5000000,
                'status_pernikahan' => 'belum_menikah',
                'jumlah_tanggungan' => 0,
            ]
        );

        // 3. Insert Matriks Penilaian Baku
        $matriks = [
            'Kebutuhan Pokok' => ['Urgensi' => 5, 'Risiko Denda' => 1, 'Fleksibilitas' => 2, 'Manfaat Masa Depan' => 3],
            'Cicilan'         => ['Urgensi' => 4, 'Risiko Denda' => 5, 'Fleksibilitas' => 1, 'Manfaat Masa Depan' => 1],
            'Tagihan'         => ['Urgensi' => 4, 'Risiko Denda' => 4, 'Fleksibilitas' => 1, 'Manfaat Masa Depan' => 1],
            'Transportasi'    => ['Urgensi' => 4, 'Risiko Denda' => 1, 'Fleksibilitas' => 3, 'Manfaat Masa Depan' => 2],
            'Tabungan'        => ['Urgensi' => 2, 'Risiko Denda' => 1, 'Fleksibilitas' => 4, 'Manfaat Masa Depan' => 5],
            'Hiburan'         => ['Urgensi' => 1, 'Risiko Denda' => 1, 'Fleksibilitas' => 5, 'Manfaat Masa Depan' => 1],
        ];

        DB::table('penilaian')->truncate(); // Bersihkan data penilaian lama (jangan lupa pastikan aman untuk dire-run)

        foreach ($matriks as $altNama => $kriteriaNilai) {
            $alt = Alternatif::where('nama_alternatif', $altNama)->first();
            if (!$alt) continue;
            
            foreach ($kriteriaNilai as $kritNama => $nilai) {
                $krit = Kriteria::where('nama_kriteria', $kritNama)->first();
                if (!$krit) continue;

                DB::table('penilaian')->insert([
                    'id_user' => $user->id_user,
                    'id_alternatif' => $alt->id_alternatif,
                    'id_kriteria' => $krit->id_kriteria,
                    'nilai' => $nilai,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 4. Dummy Hasil SAW (Asumsi pendapatan 5 juta, sesuai perhitungan Skenario B)
        $dummyHasil = [
            ['nama' => 'Cicilan',         'nilai' => 0.85, 'ranking' => 1],
            ['nama' => 'Tagihan',         'nilai' => 0.82, 'ranking' => 2],
            ['nama' => 'Kebutuhan Pokok', 'nilai' => 0.78, 'ranking' => 3],
            ['nama' => 'Transportasi',    'nilai' => 0.65, 'ranking' => 4],
            ['nama' => 'Tabungan',        'nilai' => 0.50, 'ranking' => 5],
            ['nama' => 'Hiburan',         'nilai' => 0.35, 'ranking' => 6],
        ];

        DB::table('hasil_saw')->truncate();

        foreach ($dummyHasil as $item) {
            $alt = Alternatif::where('nama_alternatif', $item['nama'])->first();
            if ($alt) {
                HasilSaw::updateOrCreate(
                    [
                        'id_user' => $user->id_user,
                        'id_alternatif' => $alt->id_alternatif,
                    ],
                    [
                        'nilai_preferensi' => $item['nilai'],
                        'ranking' => $item['ranking'],
                    ]
                );
            }
        }
    }
}
