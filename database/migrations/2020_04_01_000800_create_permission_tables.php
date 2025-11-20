<?php

// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\PermissionRegistrar;

class CreatePermissionTables extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // $tableNames = config('permission.table_names');

        // Schema::create($tableNames['permissions'], function (Blueprint $table) {
        //     $table->increments('id');
        //     $table->string('name');
        //     $table->string('guard_name');
        //     $table->timestamps();
        // });

        // Schema::create($tableNames['roles'], function (Blueprint $table) {
        //     $table->increments('id');
        //     $table->string('name')->index();
        //     $table->string('guard_name');
        //     $table->timestamps();
        // });

        // Schema::create($tableNames['model_has_permissions'], function (Blueprint $table) use ($tableNames) {
        //     $table->unsignedInteger('permission_id');
        //     $table->morphs('model');

        //     $table->foreign('permission_id')
        //         ->references('id')
        //         ->on($tableNames['permissions'])
        //         ->onDelete('cascade');

        //     $table->primary(['permission_id', 'model_id', 'model_type']);
        // });

        // Schema::create($tableNames['model_has_roles'], function (Blueprint $table) use ($tableNames) {
        //     $table->unsignedInteger('role_id');
        //     $table->morphs('model');

        //     $table->foreign('role_id')
        //         ->references('id')
        //         ->on($tableNames['roles'])
        //         ->onDelete('cascade');

        //     $table->primary(['role_id', 'model_id', 'model_type']);
        // });

        // Schema::create($tableNames['role_has_permissions'], function (Blueprint $table) use ($tableNames) {
        //     $table->unsignedInteger('permission_id');
        //     $table->unsignedInteger('role_id');

        //     $table->foreign('permission_id')
        //         ->references('id')
        //         ->on($tableNames['permissions'])
        //         ->onDelete('cascade');

        //     $table->foreign('role_id')
        //         ->references('id')
        //         ->on($tableNames['roles'])
        //         ->onDelete('cascade');

        //     $table->primary(['permission_id', 'role_id']);
        // });


        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $teams = config('permission.teams');

        if (empty($tableNames)) {
            throw new \Exception('Error: config/permission.php not loaded. Run [php artisan config:clear] and try again.');
        }
        if ($teams && empty($columnNames['team_foreign_key'] ?? null)) {
            throw new \Exception('Error: team_foreign_key on config/permission.php not loaded. Run [php artisan config:clear] and try again.');
        }

        Schema::create($tableNames['permissions'], function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->string('group_name');
            $table->smallInteger('is_parent');
            $table->string('name_translate');
            $table->timestamps();

            $table->unique(['name', 'guard_name']);
        });

        Schema::create($tableNames['roles'], function (Blueprint $table) use ($teams, $columnNames) {
            $table->bigIncrements('id');
            if ($teams || config('permission.testing')) { // permission.testing is a fix for sqlite testing
                $table->unsignedBigInteger($columnNames['team_foreign_key'])->nullable();
                $table->index($columnNames['team_foreign_key'], 'roles_team_foreign_key_index');
            }
            $table->string('name');       // For MySQL 8.0 use string('name', 125);
            $table->string('guard_name'); // For MySQL 8.0 use string('guard_name', 125);
            $table->timestamps();
            if ($teams || config('permission.testing')) {
                $table->unique([$columnNames['team_foreign_key'], 'name', 'guard_name']);
            } else {
                $table->unique(['name', 'guard_name']);
            }
        });

        Schema::create($tableNames['model_has_permissions'], function (Blueprint $table) use ($tableNames, $columnNames, $teams) {
            $table->unsignedBigInteger(PermissionRegistrar::$pivotPermission);

            $table->string('model_type');
            $table->unsignedBigInteger($columnNames['model_morph_key']);
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_permissions_model_id_model_type_index');

            $table->foreign(PermissionRegistrar::$pivotPermission)
                ->references('id')
                ->on($tableNames['permissions'])
                ->onDelete('cascade');
            if ($teams) {
                $table->unsignedBigInteger($columnNames['team_foreign_key']);
                $table->index($columnNames['team_foreign_key'], 'model_has_permissions_team_foreign_key_index');

                $table->primary([$columnNames['team_foreign_key'], PermissionRegistrar::$pivotPermission, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_permissions_permission_model_type_primary');
            } else {
                $table->primary([PermissionRegistrar::$pivotPermission, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_permissions_permission_model_type_primary');
            }

        });

        Schema::create($tableNames['model_has_roles'], function (Blueprint $table) use ($tableNames, $columnNames, $teams) {
            $table->unsignedBigInteger(PermissionRegistrar::$pivotRole);

            $table->string('model_type');
            $table->unsignedBigInteger($columnNames['model_morph_key']);
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_roles_model_id_model_type_index');

            $table->foreign(PermissionRegistrar::$pivotRole)
                ->references('id')
                ->on($tableNames['roles'])
                ->onDelete('cascade');
            if ($teams) {
                $table->unsignedBigInteger($columnNames['team_foreign_key']);
                $table->index($columnNames['team_foreign_key'], 'model_has_roles_team_foreign_key_index');

                $table->primary([$columnNames['team_foreign_key'], PermissionRegistrar::$pivotRole, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_roles_role_model_type_primary');
            } else {
                $table->primary([PermissionRegistrar::$pivotRole, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_roles_role_model_type_primary');
            }
        });

        Schema::create($tableNames['role_has_permissions'], function (Blueprint $table) use ($tableNames) {
            $table->unsignedBigInteger(PermissionRegistrar::$pivotPermission);
            $table->unsignedBigInteger(PermissionRegistrar::$pivotRole);

            $table->foreign(PermissionRegistrar::$pivotPermission)
                ->references('id')
                ->on($tableNames['permissions'])
                ->onDelete('cascade');

            $table->foreign(PermissionRegistrar::$pivotRole)
                ->references('id')
                ->on($tableNames['roles'])
                ->onDelete('cascade');

            $table->primary([PermissionRegistrar::$pivotPermission, PermissionRegistrar::$pivotRole], 'role_has_permissions_permission_id_role_id_primary');
        });

        Schema::create('menu', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 191)->unique();
            $table->string('icon', 191);
            $table->string('url', 191);
            $table->string('route_name', 191);
            $table->integer('is_header')->nullable();
            $table->integer('id_parent')->nullable();
            $table->integer('id_child')->nullable();
            $table->integer('is_active')->default(1);
            $table->integer('new')->default(0);
            $table->integer('sort')->default(1);
            $table->timestamps();
        });
        
        Schema::create('role_has_menu', function (Blueprint $table) use ($tableNames) {
            $table->unsignedBigInteger('menu_id');
            $table->unsignedBigInteger(PermissionRegistrar::$pivotRole);

            $table->foreign('menu_id')
                ->references('id')
                ->on('menu')
                ->onDelete('cascade');

            $table->foreign(PermissionRegistrar::$pivotRole)
                ->references('id')
                ->on($tableNames['roles'])
                ->onDelete('cascade');

            $table->primary(['menu_id', PermissionRegistrar::$pivotRole], 'role_has_menu_menu_id_role_id_primary');
        });
        
        Schema::create('model_has_outlets', function (Blueprint $table) use ($tableNames, $columnNames, $teams) {
            $table->string('outlet_id', 50);
            $table->string('model_type');
            $table->unsignedBigInteger($columnNames['model_morph_key']);
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_outlets_model_id_model_type_index');

            // $table->foreign('outlet_id')
            //     ->references('outlet_code')
            //     ->on('outlets')
            //     ->onDelete('cascade');

            if ($teams) {
                $table->unsignedBigInteger($columnNames['team_foreign_key']);
                $table->index($columnNames['team_foreign_key'], 'model_has_outlets_team_foreign_key_index');

                $table->primary([$columnNames['team_foreign_key'], 'outlet_id', $columnNames['model_morph_key'], 'model_type'],
                    'model_has_outlets_role_model_type_primary');
            } else {
                $table->primary(['outlet_id', $columnNames['model_morph_key'], 'model_type'],
                    'model_has_outlets_role_model_type_primary');
            }
        });

        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));

    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // $tableNames = config('permission.table_names');

        // Schema::drop($tableNames['role_has_permissions']);
        // Schema::drop($tableNames['model_has_roles']);
        // Schema::drop($tableNames['model_has_permissions']);
        // Schema::drop($tableNames['roles']);
        // Schema::drop($tableNames['permissions']);

        $tableNames = config('permission.table_names');

        if (empty($tableNames)) {
            throw new \Exception('Error: config/permission.php not found and defaults could not be merged. Please publish the package configuration before proceeding, or drop the tables manually.');
        }

        Schema::drop($tableNames['role_has_permissions']);
        Schema::drop($tableNames['model_has_roles']);
        Schema::drop($tableNames['model_has_permissions']);
        Schema::drop($tableNames['roles']);
        Schema::drop($tableNames['permissions']);
    }
}
