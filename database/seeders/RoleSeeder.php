<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::query()->updateOrCreate(
            ['name' => 'user'],
            ['description' => 'Normale gebruiker van de website.']
        );

        Role::query()->updateOrCreate(
            ['name' => 'admin'],
            ['description' => 'Beheerder van de website.']
        );

        Role::query()->updateOrCreate(
            ['name' => 'support'],
            ['description' => 'Supportmedewerker van de website.']
        );
        
        $userRoleId = Role::query()->where('name', 'user')->value('id');

        DB::table('users')
            ->whereNull('role_id')
            ->update(['role_id' => $userRoleId]);
    }
}
