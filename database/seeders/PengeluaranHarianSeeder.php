<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengeluaranHarianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user dummy jika belum ada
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

        // Kategori kecil disesuaikan dengan alternatif
        $kategori = \App\Models\Alternatif::pluck('nama_alternatif')->toArray();
        if (empty($kategori)) {
            $kategori = ['kebutuhan pokok', 'transportasi', 'tagihan', 'cicilan', 'tabungan', 'hiburan'];
        }

        // Buat dummy data untuk bulan April (tahun berjalan)
        $tahun = date('Y'); // Menggunakan tahun berjalan
        $bulan = 4; // April
        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        $data = [];
        
        foreach ($kategori as $kat) {
            // Kita set tanggalnya di awal bulan (misal tanggal 1)
            $tanggal = Carbon::createFromDate($tahun, $bulan, 1)->format('Y-m-d');
            
            // Nominal random antara 50.000 s/d 1.500.000 (kelipatan 50.000) untuk pengeluaran bulanan
            $jumlah = rand(1, 30) * 50000;
            
            $data[] = [
                'id_user' => $user->id_user,
                'tanggal' => $tanggal,
                'kategori_kecil' => $kat,
                'jumlah' => $jumlah,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Kosongkan data sebelumnya agar tidak duplikat jika dijalankan ulang
        DB::table('pengeluaran_harian')->truncate();

        // Insert batch
        DB::table('pengeluaran_harian')->insert($data);
    }
}
