<?php

namespace App\Http\Requests\News;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'post_date' => ['required', 'date'],
            'long_desc' => ['required', 'string', 'min:5'],
            'image' => $imageRules,
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,txt', 'max:10240'],
        ];
    }
}

