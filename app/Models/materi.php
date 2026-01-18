<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $fillable = [
    'kategori_id',
    'judul',
    'konten',
    'pdf',
    'youtube_url',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    public function getYoutubeIdAttribute()
{
    if (!$this->youtube_url) {
        return null;
    }

    preg_match(
        '/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]+)/',
        $this->youtube_url,
        $matches
    );

    return $matches[1] ?? null;
}
}
