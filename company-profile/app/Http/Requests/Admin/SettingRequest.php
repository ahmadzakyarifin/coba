<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,ico,svg', 'max:512'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_whatsapp' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'maps_embed' => ['nullable', 'string'],
            'facebook_url' => ['nullable', 'url', 'max:500'],
            'instagram_url' => ['nullable', 'url', 'max:500'],
            'youtube_url' => ['nullable', 'url', 'max:500'],
            'twitter_url' => ['nullable', 'url', 'max:500'],
            'video_profile_url' => ['nullable', 'url', 'max:500'],
            'sejarah' => ['nullable', 'string'],
            'tanggal_berdiri' => ['nullable', 'date'],
            'nomor_sk' => ['nullable', 'string', 'max:150'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'greeting_title' => ['nullable', 'string', 'max:255'],
            'greeting_subtitle' => ['nullable', 'string', 'max:500'],
            'greeting_date' => ['nullable', 'date'],
            'greeting_content' => ['nullable', 'string'],
            'greeting_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'site_name.required' => 'Nama situs wajib diisi.',
            'logo.max' => 'Logo maksimal 2MB.',
            'favicon.max' => 'Favicon maksimal 512KB.',
        ];
    }
}
