<?php

namespace App\Http\Requests\News;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNewsRequest extends FormRequest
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
        $imageRules = $this->hasFile('image')
            ? ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120']
            : ['nullable', 'string', 'max:2048'];

        return [
            'title' => ['sometimes', 'required', 'string', 'min:2', 'max:255'],
            'category' => ['sometimes', 'required', 'string', 'max:100'],
            'post_date' => ['sometimes', 'required', 'date'],
            'long_desc' => ['sometimes', 'required', 'string', 'min:5'],
            'image' => $imageRules,
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,txt', 'max:10240'],
        ];
    }
}

