<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KomentarFoto extends Model
{
    use HasFactory;

    protected $table = 'komentar_fotos';

    protected $fillable = [
        'foto_id',
        'user_id',
        'isi_komentar',
        'tanggal_komentar'
    ];

    // Komentar milik satu foto
    public function foto()
    {
        return $this->belongsTo(Foto::class);
    }

    // Komentar ditulis oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
