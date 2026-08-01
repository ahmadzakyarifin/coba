<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kegiatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kegiatan';

    protected $fillable = [
        'judul', 'slug', 'kategori', 'tanggal', 'lokasi', 'penyelenggara', 'gambar',
        'ringkasan', 'konten', 'tags', 'is_published', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tags' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function gallery()
    {
        return $this->hasMany(KegiatanGallery::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeLatestFirst($query)
    {
        return $query->orderByDesc('tanggal')->orderByDesc('id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
