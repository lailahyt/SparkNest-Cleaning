<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // rute sudah dilindungi middleware "auth"
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                // Saat mengubah, nama layanan ini sendiri tidak dianggap duplikat.
                Rule::unique('services', 'name')->ignore($this->route('service')),
            ],
            'description' => ['required', 'string', 'max:255'],
            'image' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',                       // SVG sengaja tidak diizinkan
                'max:2048',                                      // KB, jadi 2 MB
                'dimensions:max_width=4000,max_height=4000',
            ],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique'    => 'A service with this name already exists.',
            'image.image'    => 'The image must be a JPG, PNG or WebP file.',
            'image.mimes'    => 'The image must be a JPG, PNG or WebP file.',
            'image.max'      => 'The image must be 2 MB or smaller.',
            'image.uploaded' => 'The image could not be uploaded. It may be larger than the server allows (2 MB).',
            'image.dimensions' => 'The image must not be wider or taller than 4000 pixels.',
        ];
    }
}
