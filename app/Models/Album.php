<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Foto extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi_foto',
        'tanggal_unggah',
        'lokasi_file',
        'album_id',
        'user_id'
    ];

    // Foto milik satu album
    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    // Foto diupload oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Foto punya banyak komentar
    public function komentarFotos()
    {
        return $this->hasMany(KomentarFoto::class);
    }

    // Foto punya banyak like
    public function likeFotos()
    {
        return $this->hasMany(LikeFoto::class);
    }
}
