<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LikeFoto extends Model
{
    use HasFactory;

    protected $table = 'like_fotos';

    protected $fillable = [
        'foto_id',
        'user_id',
        'tanggal_like'
    ];

    // Like milik satu foto
    public function foto()
    {
        return $this->belongsTo(Foto::class);
    }

    // Like dilakukan oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
