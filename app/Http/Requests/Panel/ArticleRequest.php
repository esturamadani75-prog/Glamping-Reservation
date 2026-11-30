<?php

// [Anggota 4] Validasi tambah / edit artikel

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canAccessPanel();
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_published' => $this->boolean('is_published')]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:50'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'content' => ['required', 'string', 'min:50'],
            'cover_image' => ['nullable', 'url', 'max:500'],
            'is_published' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul', 'category' => 'kategori', 'excerpt' => 'ringkasan',
            'content' => 'isi artikel', 'cover_image' => 'URL gambar sampul',
        ];
    }
}
