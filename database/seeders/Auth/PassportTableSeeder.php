<?php

namespace Database\Seeders\Auth;

use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class PassportTableSeeder.
 */
class PassportTableSeeder extends Seeder
{
    use DisableForeignKeys, TruncateTable;

    /**
     * Run the database seed.
     */
    public function run()
    {
        $this->disableForeignKeys();

        $this->truncateMultiple([
            'oauth_refresh_tokens',
            'oauth_access_tokens',
            'oauth_auth_codes',
            'oauth_personal_access_clients',
            'oauth_clients',
        ]);

        $now = Carbon::now()->format('Y-m-d H:i:s');

        //For development puspose only. Don't run in production.

        //Client ID: 9175449d-478c-4b70-a325-3071af2dc16e
        //Client secret: hPXlZxCXhVMfnJYeb8Ez7iTvhVveea08pjvrBXgw
        DB::table('oauth_clients')->insert(
            [
                'id' => '9175449d-478c-4b70-a325-3071af2dc16e',
                'user_id' => null,
                'name' => 'Main Personal Access Client',
                'secret' => '$2y$10$5hTGbkledzS1aofkbE3D4uYTzAqD2j/cuzNVx.qi2mbhofNUTIH/a',
                'provider' => null,
                'redirect' => 'http://localhost',
                'personal_access_client' => true,
                'password_client' => false,
                'revoked' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // Client ID: 9175449d-6a9d-46a3-bcfc-ac737d2d82f9
        // Client secret: R7gYT0AHbiHefxpJgbBzcJgvz7EFUn6xuXHOVg2E
        DB::table('oauth_clients')->insert(
            [
                'id' => '9175449d-6a9d-46a3-bcfc-ac737d2d82f9',
                'user_id' => null,
                'name' => 'Main Password Grand Client',
                'secret' => '$2y$10$w5fRnDxJZb/8LRNR8qnIGO/WwfUXIQa5Iq../bBRr.HSOTXvH8HE6',
                'provider' => 'users',
                'redirect' => 'http://localhost',
                'personal_access_client' => false,
                'password_client' => true,
                'revoked' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        DB::table('oauth_personal_access_clients')->insert(
            [
                'client_id' => '9175449d-478c-4b70-a325-3071af2dc16e',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        $this->enableForeignKeys();
    }
}
