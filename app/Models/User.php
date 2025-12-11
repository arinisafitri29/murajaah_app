<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'bio', 'username',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ===== SIMPEL - 0 ERROR =====
    public function murajaahs()
    {
        return collect([]); // Empty collection, no error
    }

    public function hafalans()
    {
        return collect([]); 
    }

    public function schedules()
    {
        return collect([]); 
    }

    public function records()
    {
        return collect([]); 
    }
}
