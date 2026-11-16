<?php

namespace App\Http\Requests\article;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:articles,slug,' . $this->article->id],
            'body' => ['sometimes', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['boolean'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'slug.unique' => 'The slug has already been taken.',
            'body.required' => 'The body field is required.',
            'image.image' => 'The image must be an image file.',
            'image.max' => 'The image may not be greater than 2MB.',
            'categories.*.exists' => 'One of the selected categories does not exist.',
        ];
    }
}
