<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJournalRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna diizinkan melakukan request ini.
     */
    public function authorize(): bool
    {
        $jurnal = $this->route('jurnal');
        return $this->user()->isMurid() && 
               $jurnal->murid_id === $this->user()->murid->id && 
               $jurnal->status_jurnal === 'menunggu';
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
            'new_photos' => 'nullable|array|max:5',
            'new_photos.*' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
            'deleted_photos' => 'nullable|array',
            'deleted_photos.*' => 'integer|exists:jurnal_fotos,id',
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
            'new_photos.max' => 'Maksimal 5 foto kegiatan yang diperbolehkan.',
            'new_photos.*.image' => 'File harus berupa gambar.',
            'new_photos.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'new_photos.*.max' => 'Ukuran gambar maksimal 5 MB.',
        ];
    }
}
