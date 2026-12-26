<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $matricule = $this->command->ask('Matricule de l’admin');
        $motDePasse = $this->command->secret('Mot de passe de l’admin');

        User::firstOrNew(['matricule' => strtoupper($matricule)])
            ->forceFill([
                'name' => 'Admin',
                'password' => Hash::make($motDePasse),
                'role_id' => Role::where('nom', 'admin')->firstOrFail()->id,
            ])->save();
    }
}
