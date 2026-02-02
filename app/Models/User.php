<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // RELASI
    public function reseps()
    {
        return $this->hasMany(Resep::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function sukas()
    {
        return $this->hasMany(Suka::class);
    }

    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }

    public function favorits()
    {
        return $this->hasMany(Favorit::class);
    }
}
