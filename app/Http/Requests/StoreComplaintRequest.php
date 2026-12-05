<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPelapor() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:complaint_categories,id'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'location' => ['required', 'string', 'min:3', 'max:255'],
            'incident_date' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul pengaduan',
            'category_id' => 'kategori',
            'description' => 'deskripsi',
            'location' => 'lokasi kejadian',
            'incident_date' => 'tanggal kejadian',
        ];
    }
}
