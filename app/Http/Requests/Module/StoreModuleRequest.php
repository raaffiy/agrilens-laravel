<?php

namespace App\Http\Requests\Module;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreModuleRequest extends FormRequest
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
            : ($this->input('category') === 'Panduan Membuat Pupuk'
                ? ['required', 'url', 'max:2048']
                : ['nullable', 'string', 'max:2048']);

        return [
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'category' => ['required', 'string', Rule::in(['Panduan Menanam', 'Panduan Membuat Pupuk'])],
            'image' => $imageRules,
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,txt', 'max:10240'],
            'short_desc' => ['nullable', 'string', 'max:1000'],
            'long_desc' => ['nullable', 'string'],
            'benefits' => ['nullable', 'string'],
            'planting_steps' => ['nullable', 'string'],
            'care_tips' => ['nullable', 'string'],
        ];
    }
}

