<?php

namespace App\Http\Requests\Ai;

use Illuminate\Foundation\Http\FormRequest;

class AnalyzeImageRequest extends FormRequest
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
            'image' => ['required_without:base64', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'base64' => ['required_without:image', 'string'],
            'mediaType' => ['required_with:base64', 'string', 'in:image/jpeg,image/jpg,image/png,image/webp,image/gif'],
        ];
    }
}

