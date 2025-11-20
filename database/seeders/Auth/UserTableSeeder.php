<?php

namespace Database\Seeders\Auth;

use App\Models\Auth\User;
use Database\Seeders\Traits\DisableForeignKeys;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Class UserTableSeeder.
 */
class UserTableSeeder extends Seeder
{
    use DisableForeignKeys;

    /**
     * Run the database seed.
     */
    public function run()
    {
        $this->disableForeignKeys();

        // Add the master administrator, user id of 1
        User::create([
            'id' => 1,
            'first_name' => 'Main',
            'last_name' => 'Admin',
            'email' => 'admin@otomain.id',
            'password' => '12345678',
            'confirmation_code' => md5(uniqid(mt_rand(), true)),
            'confirmed' => true,
            'username' => 'admin',
            'phone' => '+62800000001001',
            'phone_confirmed' => true,
        ]);

        User::create([
            'id' => 2,
            'first_name' => 'Main',
            'last_name' => 'User',
            'email' => 'user@otomain.id',
            'password' => '12345678',
            'confirmation_code' => md5(uniqid(mt_rand(), true)),
            'confirmed' => true,
            'username' => 'user',
            'phone' => '+62800000001002',
            'phone_confirmed' => true,
        ]);

        //set User UUID (for local only)
        if (config('app.env') == 'local') {
            User::find(1)->update(['uuid' => 'f4f48ed7-68a4-4eeb-8a52-2278dd299a91']);
            User::find(2)->update(['uuid' => '5659c911-ddde-4806-a602-1554dc1f0be6']);
        }

        //update sequence on PostgreSQL
        if (DB::connection()->getDriverName() == 'pgsql') {
            DB::statement("SELECT setval('users_id_seq', (SELECT max(id)+1 FROM users), false)");
        }

        $this->enableForeignKeys();
    }
}
