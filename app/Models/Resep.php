<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    use HasFactory;

    protected $table = 'reseps';

    protected $fillable = [
        'id_user',
        'id_kategori',
        'nama_resep',
        'deskripsi',
        'bahan',
        'langkah',
        'waktu_masak',
        'tingkat_kesulitan',
        'video_url',
        'gambar',
    ];

    // RELASI
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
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
