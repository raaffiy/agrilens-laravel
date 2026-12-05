<?php

namespace App\Http\Requests\Discussion;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDiscussionRequest extends FormRequest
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
            'content' => ['sometimes', 'required', 'string', 'min:3', 'max:2000'],
            'answer' => ['nullable', 'string', 'max:5000'],
            'module_id' => ['nullable', 'integer', 'exists:modules,id'],
        ];
    }
}

