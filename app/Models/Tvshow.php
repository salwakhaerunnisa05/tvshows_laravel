<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TvShow extends Model
{
    use HasFactory;

    protected $table = 'tv_shows';

    protected $fillable = [
        'user_id',
        'title',
        'subtitle',
        'channel',
        'category',
        'rating',
        'seasons',
        'image_url',
        'description',
        'episodes',
    ];

    protected $casts = [
        'episodes' => 'array',
    ];

    // Relasi ke pemilik akun
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}