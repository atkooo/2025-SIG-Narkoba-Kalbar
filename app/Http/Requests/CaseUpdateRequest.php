<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CaseUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('id_kasus');
        return [
            'nomor_lkn'     => "required|string|max:100|unique:cases,nomor_lkn,{$id},id_kasus",
            'tanggal_kasus' => 'nullable|date',
        ];
    }
}
