<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\TransferMasterRole;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffRequest;
use App\Http\Requests\Admin\UpdateStaffRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

#[Group('Admin · Staff', weight: 10)]
class StaffController extends Controller
{
    /**
     * Elenco dello staff, ordinato per ruolo e nome.
     */
    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', User::class);

        $users = User::query()
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return UserResource::collection($users);
    }

    /**
     * Dettaglio di un membro dello staff.
     */
    public function show(User $user): UserResource
    {
        Gate::authorize('view', $user);

        return new UserResource($user);
    }

    /**
     * Crea un nuovo membro dello staff.
     * Risponde 403 se l'utente non può assegnare il ruolo richiesto, 201 se la creazione riesce.
     */
    public function store(StoreStaffRequest $request): JsonResponse
    {
        $role = UserRole::from($request->validated('role'));

        // Il permesso dipende dal ruolo richiesto: si controlla solo ora che il ruolo è valido
        Gate::authorize('create', [User::class, $role]);

        // La password viene cifrata dal cast 'hashed' del model
        $user = new User($request->safe()->only(['name', 'email', 'password']));

        // Il ruolo resta fuori dal $fillable: si assegna solo dopo il controllo dei permessi
        $user->role = $role;
        $user->save();

        return (new UserResource($user))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Modifica nome, email o password di un membro dello staff.
     * Il permesso è già stato verificato da UpdateStaffRequest.
     */
    public function update(UpdateStaffRequest $request, User $user): UserResource
    {
        $user->update($request->validated());

        return new UserResource($user);
    }

    /**
     * Elimina definitivamente un membro dello staff.
     * Risponde 204 se riesce, 403 se l'utente non può eliminarlo (compreso il master su sé stesso).
     */
    public function destroy(User $user): Response
    {
        Gate::authorize('delete', $user);

        $user->delete();

        return response()->noContent();
    }

    /**
     * Cambia il ruolo di un membro dello staff (admin ↔ moderatore).
     * Il ruolo di master non si assegna da qui: serve il trasferimento.
     */
    public function changeRole(Request $request, User $user): UserResource
    {
        // Prima il permesso sulla persona: chi non può gestirla riceve 403 senza passare dalla validazione
        Gate::authorize('update', $user);

        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $role = UserRole::from($validated['role']);

        // Poi il permesso sul ruolo: un Admin, ad esempio, non può promuovere ad Admin
        Gate::authorize('changeRole', [$user, $role]);

        $user->role = $role;
        $user->save();

        return new UserResource($user);
    }

    /**
     * Trasferisce il ruolo di master a un altro membro dello staff.
     * Solo il master può farlo, e dopo il trasferimento diventa admin.
     */
    public function transferMaster(User $user, TransferMasterRole $transferMasterRole): UserResource
    {
        Gate::authorize('transferMaster', $user);

        // Transazione e ordine delle operazioni stanno nell'azione, condivisa con il comando app:make-master
        $transferMasterRole->handle($user);

        return new UserResource($user->fresh());
    }
}
