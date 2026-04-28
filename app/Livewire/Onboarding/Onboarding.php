<?php

namespace App\Livewire\Onboarding;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('livewire.layouts.guest')]
class Onboarding extends Component
{
    public int $step = 1;

    public $pendapatan_bulanan;
    public $status_pernikahan;
    public $jumlah_anak = 0;
    public $tanggungan_orang_tua = 0;
    public $jumlah_tanggungan = 0;

    public function mount()
    {
        $user = auth()->user();
        if ($user && $user->pendapatan_bulanan && $user->status_pernikahan && $user->jumlah_tanggungan !== null) {
            return redirect()->route('dashboard');
        }
    }

    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validate([
                'pendapatan_bulanan' => 'required|numeric|min:0',
            ], [
                'pendapatan_bulanan.required' => 'Pendapatan bulanan harus diisi.',
                'pendapatan_bulanan.numeric' => 'Pendapatan bulanan harus berupa angka.',
                'pendapatan_bulanan.min' => 'Pendapatan bulanan minimal adalah 0.',
            ]);
            $this->step++;
        } elseif ($this->step === 2) {
            $this->validate([
                'status_pernikahan' => 'required|in:belum_menikah,menikah',
            ], [
                'status_pernikahan.required' => 'Status pernikahan harus dipilih.',
                'status_pernikahan.in' => 'Status pernikahan tidak valid.',
            ]);

            // Jika belum menikah, lewati step 3 (Jumlah Anak) langsung ke step 4 (Orang Tua)
            if ($this->status_pernikahan === 'belum_menikah') {
                $this->jumlah_anak = 0; // Reset jumlah anak
                $this->step = 4;
            } else {
                $this->step++;
            }
        } elseif ($this->step === 3) {
            $this->validate([
                'jumlah_anak' => 'required|numeric|min:0',
            ], [
                'jumlah_anak.required' => 'Jumlah anak harus diisi.',
                'jumlah_anak.numeric' => 'Jumlah anak harus berupa angka.',
                'jumlah_anak.min' => 'Jumlah anak minimal adalah 0.',
            ]);
            $this->step++;
        }
    }

    public function previousStep()
    {
        // Jika sedang di step 4 (Orang Tua) dan belum menikah, kembalinya ke step 2 (Status Pernikahan)
        if ($this->step === 4 && $this->status_pernikahan === 'belum_menikah') {
            $this->step = 2;
        } else {
            $this->step--;
        }
    }

    public function submit()
    {
        $rules = [
            'pendapatan_bulanan' => 'required|numeric|min:0',
            'status_pernikahan' => 'required|in:belum_menikah,menikah',
            'tanggungan_orang_tua' => 'required|numeric|min:0',
        ];

        if ($this->status_pernikahan === 'menikah') {
            $rules['jumlah_anak'] = 'required|numeric|min:0';
        }

        $this->validate($rules, [
            'pendapatan_bulanan.required' => 'Pendapatan bulanan harus diisi.',
            'pendapatan_bulanan.numeric' => 'Pendapatan bulanan harus berupa angka.',
            'pendapatan_bulanan.min' => 'Pendapatan bulanan minimal adalah 0.',
            'status_pernikahan.required' => 'Status pernikahan harus dipilih.',
            'status_pernikahan.in' => 'Status pernikahan tidak valid.',
            'jumlah_anak.required' => 'Jumlah anak harus diisi.',
            'jumlah_anak.numeric' => 'Jumlah anak harus berupa angka.',
            'jumlah_anak.min' => 'Jumlah anak minimal adalah 0.',
            'tanggungan_orang_tua.required' => 'Tanggungan orang tua harus diisi.',
            'tanggungan_orang_tua.numeric' => 'Tanggungan orang tua harus berupa angka.',
            'tanggungan_orang_tua.min' => 'Tanggungan orang tua minimal adalah 0.',
        ]);

        // Kalkulasi total tanggungan
        $this->jumlah_tanggungan = (int) $this->jumlah_anak + (int) $this->tanggungan_orang_tua;

        // Di sini Anda bisa menyimpan data ke tabel User
        $user = auth()->user();
        $user->update([
            'pendapatan_bulanan' => $this->pendapatan_bulanan,
            'status_pernikahan' => $this->status_pernikahan,
            'jumlah_tanggungan' => $this->jumlah_tanggungan,
        ]);

        // Setelah selesai, arahkan ke dashboard
        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.pages.onboarding.onboarding');
    }
}
