<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengurus extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengurus';

    protected $fillable = [
        'nama', 'jabatan', 'level', 'departemen', 'wilayah', 'foto',
        'email', 'phone', 'facebook', 'instagram', 'linkedin', 'periode',
        'sort_order', 'is_active', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public static function levels(): array
    {
        return [
            'ketua' => 'Ketua Umum',
            'dpp' => 'DPP (Pusat)',
            'dpd' => 'DPD (Provinsi)',
            'dpc' => 'DPC (Kab/Kota)',
        ];
    }
}
