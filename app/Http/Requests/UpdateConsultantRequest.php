<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConsultantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'poste_fr' => 'required|string|max:255',
            'poste_en' => 'required|string|max:255',
            'bio_fr' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
            'linkedin_url' => 'nullable|url',
        ];
    }
}
