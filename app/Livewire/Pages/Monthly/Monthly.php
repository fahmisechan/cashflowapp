<?php

namespace App\Livewire\Pages\Monthly;

use App\Models\Karyawan;
use App\Models\PengeluaranHarian;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

#[Layout('livewire.layouts.app')]
class Monthly extends Component
{
    use WithPagination;

    public int $bulan;
    public int $tahun;

    public bool $showModal = false;
    public bool $showDeleteModal = false;

    public ?int $editId = null;
    public ?int $deleteId = null;

    public string $tanggal = '';
    public string $kategori_kecil = '';
    public string $jumlah = '';

    public function mount(): void
    {
        $this->bulan = now()->month;
        $this->tahun = now()->year;
    }

    public function updatedBulan(): void
    {
        $this->resetPage();
    }

    public function updatedTahun(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['editId', 'tanggal', 'kategori_kecil', 'jumlah']);
        $this->tanggal = now()->format('Y-m');
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $pengeluaran = PengeluaranHarian::findOrFail($id);
        $this->editId = $pengeluaran->id_pengeluaran;
        $this->tanggal = $pengeluaran->tanggal->format('Y-m');
        $this->kategori_kecil = $pengeluaran->kategori_kecil;
        $this->jumlah = (string) $pengeluaran->jumlah;
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'tanggal' => 'required|date_format:Y-m',
            'kategori_kecil' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
        ]);

        // Simpan sebagai hari pertama bulan tersebut
        $validated['tanggal'] = $validated['tanggal'] . '-01';

        $karyawan = Karyawan::where('id_user', auth()->id())->first();

        if (!$karyawan) {
            session()->flash('error', 'Data karyawan tidak ditemukan.');
            return;
        }

        $bulanInput = substr($validated['tanggal'], 5, 2);
        $tahunInput = substr($validated['tanggal'], 0, 4);

        $exists = PengeluaranHarian::where('id_karyawan', $karyawan->id_karyawan)
            ->whereMonth('tanggal', $bulanInput)
            ->whereYear('tanggal', $tahunInput)
            ->where('kategori_kecil', $validated['kategori_kecil'])
            ->when($this->editId, fn($q) => $q->where('id_pengeluaran', '!=', $this->editId))
            ->exists();

        if ($exists) {
            $this->addError('kategori_kecil', 'Kategori ini sudah diinput pada bulan tersebut.');
            return;
        }

        if ($this->editId) {
            $pengeluaran = PengeluaranHarian::findOrFail($this->editId);
            $pengeluaran->update($validated);
            session()->flash('success', 'Pengeluaran berhasil diperbarui.');
        } else {
            PengeluaranHarian::create([
                'id_karyawan' => $karyawan->id_karyawan,
                ...$validated,
            ]);
            session()->flash('success', 'Pengeluaran berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        PengeluaranHarian::where('id_pengeluaran', $this->deleteId)->delete();
        $this->showDeleteModal = false;
        $this->deleteId = null;
        session()->flash('success', 'Pengeluaran berhasil dihapus.');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->showDeleteModal = false;
        $this->reset(['editId', 'deleteId', 'tanggal', 'kategori_kecil', 'jumlah']);
        $this->resetValidation();
    }

    public function render()
    {
        $karyawan = Karyawan::where('id_user', auth()->id())->first();

        $pengeluaranQuery = PengeluaranHarian::query()
            ->when($karyawan, fn ($q) => $q->where('id_karyawan', $karyawan->id_karyawan))
            ->whereMonth('tanggal', $this->bulan)
            ->whereYear('tanggal', $this->tahun)
            ->orderBy('tanggal', 'desc');

        $totalBulan = (clone $pengeluaranQuery)->sum('jumlah');
        $pengeluaran = $pengeluaranQuery->paginate(10);

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $alternatifs = \App\Models\Alternatif::all();

        return view('livewire.pages.monthly.table', [
            'pengeluaran' => $pengeluaran,
            'totalBulan' => $totalBulan,
            'namaBulan' => $namaBulan,
            'pendapatan' => $karyawan?->pendapatan_bulanan ?? 0,
            'alternatifs' => $alternatifs,
        ])->title('Pengeluaran Bulanan');
    }
}
