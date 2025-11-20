<?php

namespace Database\Seeders\Auth;

use Database\Seeders\Traits\DisableForeignKeys;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Class PermissionRoleTableSeeder.
 */
class PermissionRoleTableSeeder extends Seeder
{
    use DisableForeignKeys;

    /**
     * Run the database seed.
     */
    public function run()
    {
        $this->disableForeignKeys();

        setPermissionsTeamId(1);
        
        // Create Roles
        Role::create(['name' => config('access.users.admin_role')]);
        Role::create(['name' => config('access.users.default_role')]);
        
        $query = "INSERT INTO permissions (name,guard_name,group_name,is_parent,name_translate,created_at,updated_at) VALUES
            -- ('view backend','web','0',0,'view-backend','2023-12-13 20:55:42','2023-12-13 20:55:42'),
            ('manage brand','web','brand',1,'brand.permission.manage',NULL,NULL),
            ('list brand','web','brand',0,'brand.permission.list',NULL,NULL),
            ('create brand','web','brand',0,'brand.permission.create',NULL,NULL),
            ('edit brand','web','brand',0,'brand.permission.edit',NULL,NULL),
            ('delete brand','web','brand',0,'brand.permission.delete',NULL,NULL),
            ('manage category','web','category',1,'category.permission.manage',NULL,NULL),
            ('list category','web','category',0,'category.permission.list',NULL,NULL),
            ('create category','web','category',0,'category.permission.create',NULL,NULL),
            ('edit category','web','category',0,'category.permission.edit',NULL,NULL),
            ('delete category','web','category',0,'category.permission.delete',NULL,NULL),
            ('manage customer','web','customer',1,'customer.permission.manage',NULL,NULL),
            ('list customer','web','customer',0,'customer.permission.list',NULL,NULL),
            ('create customer','web','customer',0,'customer.permission.create',NULL,NULL),
            ('edit customer','web','customer',0,'customer.permission.edit',NULL,NULL),
            ('delete customer','web','customer',0,'customer.permission.delete',NULL,NULL),
            ('manage outlet','web','outlet',1,'outlet.permission.manage',NULL,NULL),
            ('list outlet','web','outlet',0,'outlet.permission.list',NULL,NULL),
            ('create outlet','web','outlet',0,'outlet.permission.create',NULL,NULL),
            ('edit outlet','web','outlet',0,'outlet.permission.edit',NULL,NULL),
            ('delete outlet','web','outlet',0,'outlet.permission.delete',NULL,NULL),
            ('manage product','web','product',1,'product.permission.manage',NULL,NULL),
            ('list product','web','product',0,'product.permission.list',NULL,NULL),
            ('create product','web','product',0,'product.permission.create',NULL,NULL),
            ('edit product','web','product',0,'product.permission.edit',NULL,NULL),
            ('delete product','web','product',0,'product.permission.delete',NULL,NULL),
            ('manage shift','web','shift',1,'shift.permission.manage', NULL, NULL),
            ('list shift','web','shift',0,'shift.permission.list', NULL, NULL),
            ('create shift','web','shift',0,'shift.permission.create', NULL, NULL),
            ('edit shift','web','shift',0,'shift.permission.edit', NULL, NULL),
            ('delete shift','web','shift',0,'shift.permission.delete', NULL, NULL),
            ('manage uom','web','uom',1,'uom.permission.manage', NULL, NULL),
            ('list uom','web','uom',0,'uom.permission.list', NULL, NULL),
            ('create uom','web','uom',0,'uom.permission.create', NULL, NULL),
            ('edit uom','web','uom',0,'uom.permission.edit', NULL, NULL),
            ('delete uom','web','uom',0,'uom.permission.delete', NULL, NULL),
            ('manage expense-type','web','expense-type',1,'expense-type.permission.manage', NULL, NULL),
            ('list expense-type','web','expense-type',0,'expense-type.permission.list', NULL, NULL),
            ('create expense-type','web','expense-type',0,'expense-type.permission.create', NULL, NULL),
            ('edit expense-type','web','expense-type',0,'expense-type.permission.edit', NULL, NULL),
            ('delete expense-type','web','expense-type',0,'expense-type.permission.delete', NULL, NULL),
            ('manage vendor','web','vendor',1,'vendor.permission.manage', NULL, NULL),
            ('list vendor','web','vendor',0,'vendor.permission.list', NULL, NULL),
            ('create vendor','web','vendor',0,'vendor.permission.create', NULL, NULL),
            ('edit vendor','web','vendor',0,'vendor.permission.edit', NULL, NULL),
            ('delete vendor','web','vendor',0,'vendor.permission.delete', NULL, NULL),
            ('manage stock','web','stock',1,'stock.permission.manage', NULL, NULL),
            ('list stock','web','stock',0,'stock.permission.list', NULL, NULL),
            ('create stock','web','stock',0,'stock.permission.create', NULL, NULL),
            ('edit stock','web','stock',0,'stock.permission.edit', NULL, NULL),
            ('delete stock','web','stock',0,'stock.permission.delete', NULL, NULL),
            ('manage stock-opname','web','stock-opname',1,'stock-opname.permission.manage', NULL, NULL),
            ('list stock-opname','web','stock-opname',0,'stock-opname.permission.list', NULL, NULL),
            ('create stock-opname','web','stock-opname',0,'stock-opname.permission.create', NULL, NULL),
            ('edit stock-opname','web','stock-opname',0,'stock-opname.permission.edit', NULL, NULL),
            ('delete stock-opname','web','stock-opname',0,'stock-opname.permission.delete', NULL, NULL),
            ('manage transfer-stock','web','transfer-stock',1,'transfer-stock.permission.manage', NULL, NULL),
            ('list transfer-stock','web','transfer-stock',0,'transfer-stock.permission.list', NULL, NULL),
            ('create transfer-stock','web','transfer-stock',0,'transfer-stock.permission.create', NULL, NULL),
            ('edit transfer-stock','web','transfer-stock',0,'transfer-stock.permission.edit', NULL, NULL),
            ('delete transfer-stock','web','transfer-stock',0,'transfer-stock.permission.delete', NULL, NULL),
            ('manage cashier-transaction','web','cashier-transaction',1,'cashier-transaction.permission.manage', NULL, NULL),
            ('list cashier-transaction','web','cashier-transaction',0,'cashier-transaction.permission.list', NULL, NULL),
            ('create cashier-transaction','web','cashier-transaction',0,'cashier-transaction.permission.create', NULL, NULL),
            ('edit cashier-transaction','web','cashier-transaction',0,'cashier-transaction.permission.edit', NULL, NULL),
            ('delete cashier-transaction','web','cashier-transaction',0,'cashier-transaction.permission.delete', NULL, NULL),
            ('manage expense','web','expense',1,'expense.permission.manage', NULL, NULL),
            ('list expense','web','expense',0,'expense.permission.list', NULL, NULL),
            ('create expense','web','expense',0,'expense.permission.create', NULL, NULL),
            ('edit expense','web','expense',0,'expense.permission.edit', NULL, NULL),
            ('delete expense','web','expense',0,'expense.permission.delete', NULL, NULL),
            ('manage purchase-order','web','purchase-order',1,'purchase-order.permission.manage', NULL, NULL),
            ('list purchase-order','web','purchase-order',0,'purchase-order.permission.list', NULL, NULL),
            ('create purchase-order','web','purchase-order',0,'purchase-order.permission.create', NULL, NULL),
            ('edit purchase-order','web','purchase-order',0,'purchase-order.permission.edit', NULL, NULL),
            ('delete purchase-order','web','purchase-order',0,'purchase-order.permission.delete', NULL, NULL),
            ('manage pre-order','web','pre-order',1,'pre-order.permission.manage', NULL, NULL),
            ('list pre-order','web','pre-order',0,'pre-order.permission.list', NULL, NULL),
            ('create pre-order','web','pre-order',0,'pre-order.permission.create', NULL, NULL),
            ('edit pre-order','web','pre-order',0,'pre-order.permission.edit', NULL, NULL),
            ('delete pre-order','web','pre-order',0,'pre-order.permission.delete', NULL, NULL),
            ('manage sales-order','web','sales-order',1,'sales-order.permission.manage', NULL, NULL),
            ('list sales-order','web','sales-order',0,'sales-order.permission.list', NULL, NULL),
            ('create sales-order','web','sales-order',0,'sales-order.permission.create', NULL, NULL),
            ('edit sales-order','web','sales-order',0,'sales-order.permission.edit', NULL, NULL),
            ('delete sales-order','web','sales-order',0,'sales-order.permission.delete', NULL, NULL),
            ('manage sales-payment','web','sales-payment',1,'sales-payment.permission.manage', NULL, NULL),
            ('list sales-payment','web','sales-payment',0,'sales-payment.permission.list', NULL, NULL),
            ('create sales-payment','web','sales-payment',0,'sales-payment.permission.create', NULL, NULL),
            ('edit sales-payment','web','sales-payment',0,'sales-payment.permission.edit', NULL, NULL),
            ('delete sales-payment','web','sales-payment',0,'sales-payment.permission.delete', NULL, NULL),
            ('manage sales-retur','web','sales-retur',1,'sales-retur.permission.manage', NULL, NULL),
            ('list sales-retur','web','sales-retur',0,'sales-retur.permission.list', NULL, NULL),
            ('create sales-retur','web','sales-retur',0,'sales-retur.permission.create', NULL, NULL),
            ('edit sales-retur','web','sales-retur',0,'sales-retur.permission.edit', NULL, NULL),
            ('delete sales-retur','web','sales-retur',0,'sales-retur.permission.delete', NULL, NULL),
            ('manage event','web','event',1,'event.permission.manage', NULL, NULL),
            ('list event','web','event',0,'event.permission.list', NULL, NULL),
            ('create event','web','event',0,'event.permission.create', NULL, NULL),
            ('edit event','web','event',0,'event.permission.edit', NULL, NULL),
            ('delete event','web','event',0,'event.permission.delete', NULL, NULL);";

        DB::statement($query);

        // Create Permissions
        // Permission::create(['name' => 'view backend']);

        // Permission::create(['name' => 'manage client']);
        // Permission::create(['name' => 'list client']);
        // Permission::create(['name' => 'show client']);
        // Permission::create(['name' => 'create client']);
        // Permission::create(['name' => 'edit client']);
        // Permission::create(['name' => 'update client']);
        // Permission::create(['name' => 'change client']);
        // Permission::create(['name' => 'select client']);
        // Permission::create(['name' => 'destroy client']);

        // Assign Permissions to other Roles
        // Note: Admin (User 1) Has all permissions via a gate in the AuthServiceProvider
        // $user->givePermissionTo('view backend');

        //update sequence on PostgreSQL
        if (DB::connection()->getDriverName() == 'pgsql') {
            DB::statement("SELECT setval('permissions_id_seq', (SELECT max(id)+1 FROM permissions), false)");
            DB::statement("SELECT setval('roles_id_seq', (SELECT max(id)+1 FROM roles), false)");
        }

        $this->enableForeignKeys();
    }
}
