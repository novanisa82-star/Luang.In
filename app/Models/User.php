<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
        use HasFactory, Notifiable, HasApiTokens;

    protected $guarded = ['id'];

    public function pekerjaans()
    {
        return $this->hasMany(Pekerjaan::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function laporansDiterima()
    {
        return $this->hasMany(Laporan::class, 'terlapor_id');
    }

    public function laporansDiajukan()
    {
        return $this->hasMany(Laporan::class, 'pelapor_id');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'foto_ktp',
    ];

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
            'is_suspended' => 'boolean',
        ];
    }
}
