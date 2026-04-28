<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    protected $primaryKey = 'id_user';
    protected $fillable = [
        'nama', 
        'email', 
        'password', 
        'role',
        'pendapatan_bulanan',
        'status_pernikahan',
        'jumlah_tanggungan',
    ];
    protected $hidden = ['password', 'remember_token'];
    
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'pendapatan_bulanan' => 'decimal:2',
        ];
    }

    public function pengeluaranHarian()
    {
        return $this->hasMany(PengeluaranHarian::class, 'id_user', 'id_user');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_user', 'id_user');
    }

    public function hasilSaw()
    {
        return $this->hasMany(HasilSaw::class, 'id_user', 'id_user');
    }
}
