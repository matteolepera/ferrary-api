<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\GeneratesSlug;
use App\Models\CarModel;
use App\Rules\Slug;
use Illuminate\Foundation\Http\FormRequest;

class StoreCarModelRequest extends FormRequest
{
    use GeneratesSlug;

    public function authorize(): bool
    {
        return $this->user()->can('create', CarModel::class);
    }

    /**
     * Se lo slug manca, lo genera dal nome.
     */
    protected function prepareForValidation(): void
    {
        $this->generateSlugFrom('name');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            // unique conta anche i modelli nel cestino, come il vincolo del database
            'slug' => ['required', 'string', 'max:255', new Slug, 'unique:car_models,slug'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'predecessor_id' => ['nullable', 'integer', 'exists:car_models,id'],
            'description' => ['required', 'array'],
            'description.it' => ['required', 'string', 'max:5000'],
            'description.en' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
