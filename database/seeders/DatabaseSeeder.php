<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with local development data.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin']);

        // The factory password is "password", so never create this account in production.
        if (! app()->isProduction() && ! User::where('email', 'admin@example.com')->exists()) {
            User::factory()
                ->create(['name' => 'Admin User', 'email' => 'admin@example.com'])
                ->assignRole($role);
        }

        $this->call([
            StageSeeder::class,
            CategorySeeder::class,
            TypeSeeder::class,
            StackSeeder::class,
            LinkTypeSeeder::class,
            ProjectSeeder::class,
        ]);
    }
}
