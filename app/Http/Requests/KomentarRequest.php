<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KomentarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // return true;
        return session('username') != null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "wisata_id" => ['required', "numeric"],
            "komentar" => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            "wisata_id.required" => "tidak ada wisata!",
            "wisata_id.numeric" => "id wisata harus berupa angka!",
            "komentar.required" => "Komentar tidak boleh kosong!"
        ];
    }
}
