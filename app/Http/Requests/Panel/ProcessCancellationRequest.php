<?php

// [Anggota 4] Validasi keputusan staff atas pengajuan pembatalan

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class ProcessCancellationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canAccessPanel();
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:approve,reject'],
            'staff_note' => ['nullable', 'required_if:decision,reject', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return ['decision' => 'keputusan', 'staff_note' => 'catatan administrasi'];
    }

    public function messages(): array
    {
        return ['staff_note.required_if' => 'Catatan wajib diisi saat menolak pengajuan.'];
    }
}
