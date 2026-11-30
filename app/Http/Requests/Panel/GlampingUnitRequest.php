<?php

// [Anggota 4] Validasi tambah / edit unit glamping

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class GlampingUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canAccessPanel();
    }

    protected function prepareForValidation(): void
    {
        // Textarea fasilitas: satu fasilitas per baris -> array
        $facilities = collect(preg_split('/\r\n|\r|\n/', (string) $this->facilities_text))
            ->map(fn ($f) => trim($f))->filter()->values()->all();

        $this->merge([
            'facilities' => $facilities,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'capacity' => ['required', 'string', 'max:60'],
            'stock_total' => ['required', 'integer', 'min:0', 'max:100'],
            'price_per_night' => ['required', 'integer', 'min:10000', 'max:100000000'],
            'facilities' => ['array', 'max:20'],
            'facilities.*' => ['string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama unit', 'category' => 'kategori', 'capacity' => 'kapasitas',
            'stock_total' => 'stok total', 'price_per_night' => 'tarif harian', 'image_url' => 'URL gambar',
        ];
    }
}
