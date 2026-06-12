<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJournalRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna diizinkan melakukan request ini.
     */
    public function authorize(): bool
    {
        return $this->user()->isMurid();
    }

    /**
     * Aturan validasi untuk request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tanggal_kegiatan' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'deskripsi_kegiatan' => 'required|string',
            'kendala' => 'nullable|string',
            'photos' => 'required|array|min:1|max:5',
            'photos.*' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120', // Maks 5MB per foto
        ];
    }

    /**
     * Pesan kesalahan kustom.
     */
    public function messages(): array
    {
        return [
            'tanggal_kegiatan.required' => 'Tanggal kegiatan wajib diisi.',
            'jam_mulai.required' => 'Jam mulai kegiatan wajib diisi.',
            'jam_selesai.required' => 'Jam selesai kegiatan wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'deskripsi_kegiatan.required' => 'Deskripsi kegiatan wajib diisi.',
            'photos.required' => 'Minimal 1 foto kegiatan wajib diunggah.',
            'photos.min' => 'Minimal 1 foto kegiatan wajib diunggah.',
            'photos.max' => 'Maksimal 5 foto kegiatan yang diperbolehkan.',
            'photos.*.image' => 'File harus berupa gambar.',
            'photos.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran gambar maksimal 5 MB.',
        ];
    }
}
