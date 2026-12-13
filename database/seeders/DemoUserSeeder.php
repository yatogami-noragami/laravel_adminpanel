<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Create/update the public read-only demo account.
     *
     * Credentials (intended to be public, e.g. on the portfolio):
     *   email:    demo@yokouso.cv
     *   password: demo1234
     *
     * Role "admin" is required here: category/item pages sit behind
     * admin_auth, which 404s role "user", so a user-role demo would
     * see an empty panel. DemoReadOnlyMiddleware blocks every
     * data-changing request (including the legacy GET delete routes),
     * so the demo can view the dashboard, items and categories but
     * cannot create, edit or delete anything.
     *
     * Safe to run repeatedly:
     *   php artisan db:seed --class=DemoUserSeeder
     */
    public function run(): void
    {
        $demo = User::updateOrCreate(
            ['email' => 'demo@yokouso.cv'],
            [
                'name' => 'Demo User',
                'role' => 'admin',
                'password' => Hash::make('demo1234'),
            ]
        );

        // email_verified_at is not mass-assignable; set it directly so
        // "verified" middleware never blocks the demo account.
        if (! $demo->email_verified_at) {
            $demo->forceFill(['email_verified_at' => now()])->save();
        }
    }
}
