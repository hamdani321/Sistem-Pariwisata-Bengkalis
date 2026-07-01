<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WisataRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "nama" => ['required'],
            "deskripsi" => ['required'],
            "lokasi" => ['required'],
            "kategori" => ["required", "not_in:Pilih"],
            "latitude" => ['required'],
            "longitude" => ['required'],
            "foto.*" => ['required', "file", "mimes:jpg,jpeg,png"]
        ];
    }

    public function messages(): array
    {
        return [
            "nama.required" => "Nama tidak boleh kosong!",
            "deskripsi.required" => "Deskripsi tidak boleh kosong!",
            "lokasi.required" => "Lokasi tidak boleh kosong!",
            "latitude.required" => "Latitude tidak boleh kosong!",
            "longitude.required" => "Longitude tidak boleh kosong!",
            "foto.required" => "Foto tidak boleh kosong!",
            "kategori.required" => 'Kategori tidak boleh kosong!',
            "kategori.not_in" => "Silahkan pilih kategori!"
        ];
    }
}
