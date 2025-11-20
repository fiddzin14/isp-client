<?php

namespace Database\Seeders;

use App\Models\Main\Setting\Setting;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;

/**
 * Class SettingTableSeeder.
 */
class SettingTableSeeder extends Seeder
{
    use DisableForeignKeys, TruncateTable;

    /**
     * Run the database seed.
     */
    public function run()
    {
        $this->disableForeignKeys();
        $this->truncateMultiple(['settings']);

        factory(Setting::class)->create(
            [
                'name' => 'FIDZ APP',
            ]
        );

        // //update sequence on PostgreSQL
        // if (DB::connection()->getDriverName() == 'pgsql') {
        //     DB::statement("SELECT setval('settings_id_seq', (SELECT max(id)+1 FROM settings), false)");
        // }

        $this->enableForeignKeys();
    }
}
