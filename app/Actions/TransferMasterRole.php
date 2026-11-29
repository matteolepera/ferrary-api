<?php

namespace App\Actions;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Passa il ruolo di Master a un altro utente: il Master attuale diventa Admin.
 * La usano sia l'area admin sia il comando app:make-master.
 */
class TransferMasterRole
{
    /**
     * Prima declassa, poi promuove, in un'unica transazione: non resta mai un momento con due Master.
     */
    public function handle(User $newMaster): void
    {
        DB::transaction(function () use ($newMaster) {
            User::where('role', UserRole::Master)
                ->whereKeyNot($newMaster->id)
                ->update(['role' => UserRole::Admin]);

            $newMaster->forceFill(['role' => UserRole::Master])->save();
        });
    }
}
