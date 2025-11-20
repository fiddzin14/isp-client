<?php

namespace Database\Seeders;

use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Class MasterTableSeeder.
 */
class MasterTableSeeder extends Seeder
{
    use DisableForeignKeys, TruncateTable;

    /**
     * Run the database seed.
     */
    public function run()
    {
        $this->disableForeignKeys();
        $this->truncateMultiple([
            'categories',
            // 'menu',
            'outlet_type',
            'outlets',
            'payment_type',
        ]);
        
        $this->enableForeignKeys();

        $query = "INSERT INTO categories (category_id,category_name,category_status,created_by,updated_by,created_at,updated_at) VALUES
            ('VOUCHER','VOUCHER',1,1,1,'2023-12-03 17:30:22','2024-08-09 03:27:01'),
            ('SP DATA','SP DATA',1,1,1,'2024-07-25 21:45:29','2024-08-09 03:26:47'),
            ('SP REGULER','SP REGULER',1,1,1,'2024-08-09 03:01:14','2024-08-09 03:26:54');";

        DB::statement($query);

        $query = "INSERT INTO customers (cust_code,cust_name,contact,email,address,province,city,kecamatan,kelurahan,kode_pos,longitude,latitude,description,reff_code,foto,is_active,cust_status,cust_debt,created_by,updated_by,created_at,updated_at,max_kredit) VALUES
            ('PL001','Hafidz Awaludin','08917298','hafidzawaludin79@gmail.com','Citayam Grande Valley Residence','Jawa Barat','Bandung','Buah batu','Batu','121929','09','09','Pices','asas',NULL,1,1,2515000.00,1,NULL,'2023-12-29 15:33:35','2024-07-25 21:56:01',50000000.00),
            ('TEST1','TEST','0811111111111','TEST@GMAIL.COM','TEST','TEST','TEST','TEST','TEST','TEST',NULL,NULL,'TEST',NULL,NULL,1,1,0.00,1,NULL,'2024-08-09 03:31:33','2024-08-09 03:31:33',NULL);";

        DB::statement($query);

        $query = "INSERT INTO outlet_type (type_name,is_warehouse,created_at,updated_at) VALUES
            ('Grosir',0,NULL,NULL),
            ('Toko',0,NULL,NULL),
            ('Gudang',1,NULL,NULL);";

        DB::statement($query);

        $query = "INSERT INTO outlets (outlet_code,outlet_name,email,address,province,city,kecamatan,kelurahan,kode_pos,longitude,latitude,pic,pic_contact,manager,no_telp,outlet_type,description,is_active,created_by,updated_by,created_at,updated_at) VALUES
            ('OTL0001','Head Office','hafidzawaludin79@gmail.com','Citayam Grande Valley Residence','Jawa Barat','Bandung','Buah batu','Batu','121929','09','09','Udin','0898798712','Hafidz Awaludin','12289739823',1,'Piices',0,1,1,'2023-12-16 16:18:14','2025-05-27 15:53:50'),
            ('OTL0002','Cabang 1','hafidzawaludin9@gmail.com','Citayam Grande Valley Residence','Jawa Barat','Bandung','Buah batu','Batu','121929','09','09','Udin','0898798712','Hafidz Awaludin','12289739823',2,'Piices',0,1,1,'2023-12-16 16:18:14','2025-05-27 15:53:42'),
            ('001','PUMA CELL','aaa@gmal.com','aaa','aaa','aa','aa','aa','62115',NULL,NULL,'aa','aa','DIVA','081111111',2,NULL,1,1,NULL,'2025-05-27 15:48:14','2025-05-27 15:48:14'),
            ('002','PUMA AKSESORIS','aaaa@gmail.com','aaa','aa','aa','aa','aa','62111',NULL,NULL,'aa','aa','aaa','081111111',2,NULL,1,1,NULL,'2025-05-27 15:49:05','2025-05-27 15:49:05'),
            ('PUMA GROSIR','PUMA GROSIR','aaaaa@gmail.com','a','aaaaaaaaaaaa','aaaa','a','aaaaaaaaaa','62111',NULL,NULL,'aaaaaaaaaa','aaaaaaaaaaaaaaa','PUMA GROSIR','08111111',1,NULL,1,1,NULL,'2025-05-27 15:49:49','2025-05-27 15:49:49'),
            ('ZAGIO CELL','ZAGIO CELL','aaaaaaaaaa@gmail.com','a','aaaaaaaaaaaaa','aaaaaaaaaaaaaaaaaaaaa','aaaaaaa','aaaaaa','aaa','a','a','aaaaaaaaaaaaaaa','aa','aa','aaaa',2,NULL,1,1,NULL,'2025-05-27 15:50:48','2025-05-27 15:50:48'),
            ('GUDANG ACC','GUDANG ACC','aaaaaaaaaaaaa@gmail.com','a','a','a','a','a','a','a',NULL,'aaaaaaaa','aaaaaaaaaaaa','a','a',3,NULL,1,1,NULL,'2025-05-27 15:52:04','2025-05-27 15:52:04'),
            ('GUDANG VOUCHER','GUDANG VOUCHER','aaaaas@gmail.com','aa','aaaaaaaaaaaaa','aaaaaaaaaaaaaa','a','a','a','a','a','aaaaaaaa','aaaa','a','aa',3,NULL,1,1,NULL,'2025-05-27 15:52:55','2025-05-27 15:52:55');";

        DB::statement($query);

        $query = "INSERT INTO payment_type (`type`,type_name,is_debt,created_at,updated_at) VALUES
            (1,'Tunai',0,NULL,NULL),
            (1,'Kredit',1,NULL,NULL),
            (2,'Tunai',0,NULL,NULL),
            (2,'Kredit',1,NULL,NULL);";

        DB::statement($query);

        // $query = "";

        // DB::statement($query);
    }
}
