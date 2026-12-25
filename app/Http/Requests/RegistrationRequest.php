<?php

namespace App\Http\Requests;

use App\Models\Registration;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'min:8', 'max:30', 'regex:/^[0-9\s()+\-]+$/'],
            'institution' => ['required', 'string', 'max:255'],
            'participant_type' => ['required', Rule::in(array_keys(Registration::PARTICIPANT_TYPES))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Alamat email harus berupa alamat email yang valid.',
            'email.max' => 'Alamat email maksimal 255 karakter.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.min' => 'Nomor HP minimal 8 karakter.',
            'phone.max' => 'Nomor HP maksimal 30 karakter.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka dan tanda +()-.',
            'institution.required' => 'Instansi wajib diisi.',
            'institution.max' => 'Instansi maksimal 255 karakter.',
            'participant_type.required' => 'Kategori peserta wajib dipilih.',
            'participant_type.in' => 'Kategori peserta tidak valid.',
        ];
    }
}
