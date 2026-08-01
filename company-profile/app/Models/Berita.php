<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berita extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'berita';

    protected $fillable = [
        'judul', 'slug', 'kategori', 'tanggal_terbit', 'gambar', 'ringkasan', 'konten',
        'tags', 'is_published', 'is_featured', 'views', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'tags' => 'array',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeLatestFirst($query)
    {
        return $query->orderByDesc('tanggal_terbit')->orderByDesc('id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
