<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\GeneratesSlug;
use App\Models\Category;
use App\Rules\Slug;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    use GeneratesSlug;

    public function authorize(): bool
    {
        return $this->user()->can('create', Category::class);
    }

    /**
     * Se lo slug manca, lo genera dal nome italiano.
     */
    protected function prepareForValidation(): void
    {
        $this->generateSlugFrom('name.it');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'array'],
            'name.it' => ['required', 'string', 'max:100'],
            'name.en' => ['nullable', 'string', 'max:100'],
            // Solo minuscole, numeri e trattini singoli tra le parole
            'slug' => ['required', 'string', 'max:120', new Slug, 'unique:categories,slug'],
            // 'sometimes': se manca, il database usa il valore predefinito 0
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
