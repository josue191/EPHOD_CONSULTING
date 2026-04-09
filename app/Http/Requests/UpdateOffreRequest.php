<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOffreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'position_fr' => 'required|string|max:255',
            'position_en' => 'required|string|max:255',
            'description_fr' => 'required|string',
            'description_en' => 'required|string',
            'mission_fr' => 'required|string',
            'mission_en' => 'required|string',
            'profil_fr' => 'required|string',
            'profil_en' => 'required|string',
            'location' => 'required|string|max:255',
            'contract_type' => 'required|string|max:100',
            'deadline' => 'nullable|date',
        ];
    }
}
