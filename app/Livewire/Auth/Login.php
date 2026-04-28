<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

#[Layout('livewire.layouts.guest')]
class Login extends Component
{
    public $email;
    public $password;

    public function login()
    {
        $credentials = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            session()->regenerate();

            // Cek apakah user sudah mengisi data onboarding
            $user = Auth::user();

            if (!$user->pendapatan_bulanan || !$user->status_pernikahan || $user->jumlah_tanggungan === null) {
                return redirect()->route('onboarding');
            }

            return redirect()->intended(route('dashboard'));
        }

        $this->addError('email', 'Email atau password salah.');
    }

    public function render()
    {
        return view('livewire.pages.auth.login');
    }
}
