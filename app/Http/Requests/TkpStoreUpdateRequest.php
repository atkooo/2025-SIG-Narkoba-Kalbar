<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TkpStoreUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'province_code' => 'required|string|max:10',
            'regency_code'  => 'required|string|max:10',
            'district_code' => 'required|string|max:10',
            'village_code'  => 'required|string|max:10',
            'nama_tkp'      => 'nullable|string|max:150',
            'detail_tkp'    => 'nullable|string',
            'lat'           => 'required|numeric|between:-90,90',
            'lng'           => 'required|numeric|between:-180,180',
        ];
    }
}
