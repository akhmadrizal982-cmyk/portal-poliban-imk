<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tag = $this->route('tag');
        $tagId = is_object($tag) ? $tag->id : $tag;

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                Rule::unique('tags', 'name')->ignore($tagId),
            ],
            'slug' => [
                'nullable',
                'string',
                'max:60',
                'alpha_dash',
                Rule::unique('tags', 'slug')->ignore($tagId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama tag wajib diisi.',
            'name.min' => 'Nama tag minimal 2 karakter.',
            'name.max' => 'Nama tag maksimal 50 karakter.',
            'name.unique' => 'Nama tag tersebut sudah terdaftar.',
            'slug.unique' => 'Slug tag sudah digunakan.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, dan tanda hubung.',
        ];
    }
}
