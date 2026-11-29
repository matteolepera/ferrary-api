<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Valida la modifica di nome, email e password di un membro dello staff.
 * Il ruolo non si modifica qui: ha un endpoint dedicato.
 */
class UpdateStaffRequest extends FormRequest
{
    /**
     * Il permesso non dipende dai dati inviati: si controlla prima della validazione,
     * così chi non ha il permesso riceve 403 senza alcun dettaglio sui campi.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('user'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var User $user */
        $user = $this->route('user');

        return [
            // Ogni campo è facoltativo: il frontend invia solo quelli modificati
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'password' => ['sometimes', 'required', 'string', Password::min(8)],
        ];
    }
}
