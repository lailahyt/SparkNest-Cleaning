<?php

namespace App\Http\Requests;

use App\Models\QuoteRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuoteRequest extends FormRequest
{
    // Jika validasi gagal, kembali ke halaman depan tepat di bagian formulir.
    protected $redirect = '/#quote';

    public function authorize(): bool
    {
        return true; // formulir publik, tanpa login
    }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:100'],
            'email'          => ['required', 'email', 'max:255'],
            // Hanya layanan yang aktif yang boleh dipilih.
            'service_id'     => ['required', 'integer', Rule::exists('services', 'id')->where('is_active', true)],
            'home_size'      => ['required', Rule::in(array_keys(QuoteRequest::HOME_SIZES))],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'message'        => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'service_id.required'            => 'Please select a service.',
            'service_id.exists'              => 'Please choose one of the available services.',
            'home_size.required'             => 'Please select your home size.',
            'home_size.in'                   => 'Please choose one of the listed home sizes.',
            'preferred_date.after_or_equal'  => 'The preferred date cannot be in the past.',
        ];
    }

    public function attributes(): array
    {
        return [
            'service_id'     => 'service',
            'home_size'      => 'home size',
            'preferred_date' => 'preferred date',
        ];
    }
}
