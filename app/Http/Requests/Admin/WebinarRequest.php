<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class WebinarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'speaker' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'registration_deadline' => ['required', 'date', 'before_or_equal:starts_at'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul webinar wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'speaker.required' => 'Pembicara wajib diisi.',
            'starts_at.required' => 'Tanggal mulai wajib diisi.',
            'starts_at.date' => 'Tanggal mulai tidak valid.',
            'ends_at.date' => 'Tanggal selesai tidak valid.',
            'ends_at.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'location.required' => 'Lokasi atau platform wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka.',
            'quota.min' => 'Kuota minimal 1 bila diisi.',
            'registration_deadline.required' => 'Batas pendaftaran wajib diisi.',
            'registration_deadline.date' => 'Batas pendaftaran tidak valid.',
            'registration_deadline.before_or_equal' => 'Batas pendaftaran tidak boleh melewati tanggal mulai.',
            'poster.image' => 'Berkas harus berupa gambar.',
            'poster.mimes' => 'Poster harus berformat JPG, JPEG, PNG, atau WebP.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ];
    }
}
