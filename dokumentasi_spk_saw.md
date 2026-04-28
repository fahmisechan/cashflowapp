# Dokumentasi Sistem SPK Metode SAW

## Judul

Sistem Pendukung Keputusan Penentuan Prioritas Pengeluaran Karyawan
Berdasarkan Pendapatan Menggunakan Metode SAW

------------------------------------------------------------------------

## 1. Database

### Tabel Users

-   id_user
-   nama
-   email
-   email_verified_at
-   password
-   role
-   pendapatan_bulanan
-   status_pernikahan
-   jumlah_tanggungan
-   remember_token
-   timestamps

### Tabel Kriteria

-   id_kriteria
-   nama_kriteria
-   tipe (benefit/cost)
-   timestamps

### Tabel Bobot Kriteria

-   id_bobot
-   id_kriteria
-   bobot
-   timestamps

### Tabel Alternatif

-   id_alternatif
-   nama_alternatif
-   timestamps

### Tabel Penilaian

-   id_penilaian
-   id_user
-   id_kriteria
-   id_alternatif
-   nilai
-   timestamps

### Tabel Hasil SAW

-   id_hasil
-   id_user
-   id_alternatif
-   nilai_preferensi
-   ranking
-   timestamps

### Tabel Pengeluaran Harian

-   id_pengeluaran
-   id_user
-   tanggal
-   kategori_kecil
-   jumlah
-   timestamps

------------------------------------------------------------------------

## 2. Alternatif (Yang Diranking)

-   A1: Kebutuhan Pokok
-   A2: Tagihan
-   A3: Cicilan
-   A4: Transportasi
-   A5: Tabungan
-   A6: Hiburan

------------------------------------------------------------------------

## 3. Kriteria Penilaian

-   C1: Tingkat Urgensi (Benefit) - Seberapa penting pengeluaran ini
-   C2: Risiko Keterlambatan/Denda (Benefit) - Risiko jika ditunda
-   C3: Fleksibilitas Anggaran (Cost) - Apakah nominalnya bisa ditekan
-   C4: Manfaat Jangka Panjang (Benefit) - Nilai investasi untuk masa depan

------------------------------------------------------------------------

## 4. Bobot Kriteria Berdasarkan Pendapatan

Nilai bobot bersifat dinamis (berubah sesuai rentang gaji karyawan):

**Gaji < 5 Juta (Fokus Bertahan Hidup & Kewajiban)**
-   C1 (Urgensi) = 0.45
-   C2 (Risiko) = 0.35
-   C3 (Fleksibilitas) = 0.15
-   C4 (Masa Depan) = 0.05

**Gaji 5 Juta - 10 Juta (Mulai Memikirkan Tabungan)**
-   C1 (Urgensi) = 0.35
-   C2 (Risiko) = 0.30
-   C3 (Fleksibilitas) = 0.15
-   C4 (Masa Depan) = 0.20

**Gaji > 10 Juta (Bebas Finansial & Fokus Investasi)**
-   C1 (Urgensi) = 0.20
-   C2 (Risiko) = 0.20
-   C3 (Fleksibilitas) = 0.20
-   C4 (Masa Depan) = 0.40

------------------------------------------------------------------------

## 5. Matriks Penilaian Alternatif (Skala 1-5)

Berikut adalah "Nilai" tetap untuk masing-masing pengeluaran:

| Alternatif | C1 (Benefit) | C2 (Benefit) | C3 (Cost) | C4 (Benefit) |
| :--- | :---: | :---: | :---: | :---: |
| Kebutuhan Pokok | 5 | 1 | 2 | 3 |
| Cicilan | 4 | 5 | 1 | 1 |
| Tagihan | 4 | 4 | 1 | 1 |
| Transportasi | 4 | 1 | 3 | 2 |
| Tabungan | 2 | 1 | 4 | 5 |
| Hiburan | 1 | 1 | 5 | 1 |

------------------------------------------------------------------------

## 4. Langkah Metode SAW

1.  Input data
2.  Konversi ke nilai numerik
3.  Normalisasi
    -   Benefit: nilai / max
    -   Cost: min / nilai
4.  Hitung preferensi
    -   V = Σ (R × W)
5.  Ranking

------------------------------------------------------------------------

## 5. Alur Sistem

1.  Register
2.  Login
3.  Isi profil
4.  Input pengeluaran
5.  Proses SAW
6.  Tampilkan hasil

------------------------------------------------------------------------

## 6. Output

Ranking prioritas pengeluaran

------------------------------------------------------------------------

## Selesai
