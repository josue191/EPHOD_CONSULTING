<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRealisationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title_fr' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_fr' => 'required|string',
            'description_en' => 'required|string',
            'client_name' => 'nullable|string|max:255',
            'sector' => 'nullable|string|max:255',
            'status' => 'required|in:IN_PROGRESS,COMPLETED',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
            'pdf_file' => 'nullable|mimes:pdf|max:10240',
        ];
    }
}
