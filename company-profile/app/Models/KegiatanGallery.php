<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanGallery extends Model
{
    use HasFactory;

    protected $table = 'kegiatan_gallery';

    protected $fillable = ['kegiatan_id', 'image_url', 'caption', 'sort_order'];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
