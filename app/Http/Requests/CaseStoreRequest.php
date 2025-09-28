<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CaseStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'nomor_lkn'     => 'required|string|max:100|unique:cases,nomor_lkn',
            'tanggal_kasus' => 'nullable|date',
        ];
    }
}
