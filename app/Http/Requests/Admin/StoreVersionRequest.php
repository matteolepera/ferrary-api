<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\GeneratesSlug;
use App\Http\Requests\Admin\Concerns\VersionDetailsRules;
use App\Models\Version;
use App\Rules\Slug;
use Illuminate\Foundation\Http\FormRequest;

class StoreVersionRequest extends FormRequest
{
    use GeneratesSlug, VersionDetailsRules;

    public function authorize(): bool
    {
        return $this->user()->can('create', Version::class);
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
            'slug' => ['required', 'string', 'max:255', new Slug, 'unique:versions,slug'],
            ...$this->versionRules(),
            'description' => ['sometimes', 'array'],
            'description.it' => ['nullable', 'string', 'max:5000'],
            'description.en' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            ...$this->specsRules(),
            ...$this->powertrainRules(),
        ];
    }
}
