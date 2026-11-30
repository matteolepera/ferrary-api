<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterUserSeeder extends Seeder
{
    /**
     * L'utente master, con le credenziali di MASTER_EMAIL e MASTER_PASSWORD nel file .env.
     */
    public function run(): void
    {
        $email = config('ferrary.master.email');
        $password = config('ferrary.master.password');

        if (! $email || ! $password) {
            $this->command->warn('MASTER_EMAIL o MASTER_PASSWORD non impostati: utente master non creato.');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);

        $user->forceFill([
            // Il README chiede solo email e password: MASTER_NAME spesso resta vuoto
            'name' => config('ferrary.master.name') ?: 'Master',
            'password' => $password,
            'role' => UserRole::Master,
        ])->save();
    }
}
