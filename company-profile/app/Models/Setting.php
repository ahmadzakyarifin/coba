<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name', 'tagline', 'logo_url', 'favicon_url',
        'contact_email', 'contact_phone', 'contact_whatsapp', 'address', 'maps_embed',
        'facebook_url', 'instagram_url', 'youtube_url', 'twitter_url',
        'video_profile_url',
        'sejarah', 'tanggal_berdiri', 'nomor_sk', 'visi', 'misi',
        'greeting_title', 'greeting_subtitle', 'greeting_date', 'greeting_content', 'greeting_image',
        'meta_description', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_berdiri' => 'date',
            'greeting_date' => 'date',
        ];
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
