<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Valida i dati per creare un nuovo membro dello staff.
 * I permessi (chi può creare quale ruolo) li controlla il controller tramite la UserPolicy.
 */
class StoreStaffRequest extends FormRequest
{
    /**
     * Sempre vero: il permesso dipende dal ruolo richiesto, affidabile solo dopo la validazione,
     * e per questo lo controlla il controller.
     */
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)],
            'role' => ['required', Rule::enum(UserRole::class)],
        ];
    }
}
