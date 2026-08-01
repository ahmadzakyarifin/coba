<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SliderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'tag' => ['nullable', 'string', 'max:100'],
            'event_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'link_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];

        // saat create, gambar wajib
        if ($this->isMethod('post')) {
            $rules['image'][] = 'required';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul slider wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Gambar slider maksimal 2MB.',
        ];
    }
}
