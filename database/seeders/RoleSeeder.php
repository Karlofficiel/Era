<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;


class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'parrain', 'filleul'] as $nom) {
            Role::firstOrCreate(['nom' => $nom]);
        }
    }
}
