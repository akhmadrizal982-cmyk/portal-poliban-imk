<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $project = $this->route('project');
        $projectId = is_object($project) ? $project->id : $project;

        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('student_projects', 'slug')->ignore($projectId),
            ],
            'student_name' => ['required', 'string', 'min:2', 'max:150'],
            'description' => ['required', 'string', 'min:20'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'tags' => ['required', 'array', 'min:1'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul proyek wajib diisi.',
            'title.min' => 'Judul proyek minimal 3 karakter.',
            'slug.unique' => 'Slug proyek sudah digunakan.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, dan tanda hubung.',
            'student_name.required' => 'Nama mahasiswa wajib diisi.',
            'description.required' => 'Deskripsi proyek wajib diisi.',
            'description.min' => 'Deskripsi proyek minimal 20 karakter.',
            'thumbnail_file.image' => 'File thumbnail harus berupa gambar.',
            'thumbnail_file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
            'thumbnail_file.max' => 'Ukuran gambar maksimal 2 MB.',
            'project_url.url' => 'Tautan proyek harus berupa URL yang valid (mis. https://...).',
            'tags.required' => 'Pilih minimal satu tag untuk proyek ini.',
            'tags.min' => 'Pilih minimal satu tag untuk proyek ini.',
            'tags.*.exists' => 'Tag yang dipilih tidak valid.',
        ];
    }
}
