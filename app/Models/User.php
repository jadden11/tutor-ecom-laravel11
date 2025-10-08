<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
        ];
    }

        public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    //     public function canAccessFilament(): bool
    // {
    //     // Sesuaikan logika ini. Contoh: hanya user dengan email admin@example.com yang bisa akses
    //     return str_ends_with($this->email, '@admin.com') || $this->email === 'admin@example.com'; 
    //     // Anda mungkin perlu menambahkan kolom 'is_admin' di tabel user untuk kontrol yang lebih baik.
    // }
}
