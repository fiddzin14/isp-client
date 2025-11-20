<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Menus Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used in menu items throughout the system.
    | Regardless where it is placed, a menu item can be listed here so it is easily
    | found in a intuitive way.
    |
    */

    'backend' => [
        'access' => [
            'title' => 'Akses',

            'sites' => [
                'all' => 'Semua Client',
                'create' => 'Buat Client',
                'edit' => 'Edit Client',
                'management' => 'Manajemen Client',
                'main' => 'Client',
            ],

            'roles' => [
                'all' => 'Semua Peran',
                'create' => 'Buat Peran',
                'edit' => 'Edit Peran',
                'management' => 'Peran',
                'main' => 'Peran',
            ],

            'users' => [
                'all' => 'Semua Akun',
                'change-password' => 'Ubah Sandi',
                'create' => 'Buat Akun',
                'active' => 'Akun Aktif',
                'deactivated' => 'Akun Non Aktif',
                'deleted' => 'Akun Dihapus',
                'edit' => 'Edit Akun',
                'main' => 'Akun',
                'view' => 'Lihat Akun',
            ],
        ],

        'log-viewer' => [
            'main' => 'Pengamat Catatan',
            'dashboard' => 'Dasbor',
            'logs' => 'Catatan',
            'log' => 'Catatan',
            'no-statistics' => 'Belum ada statistik untuk ditampilkan.',
            'deletemodaltitle' => 'Hapus file Catatan',
            'deletemodaltext' => 'Yakin akan <span class="label label-danger">MENGHAPUS</span> file catatan ini?',
        ],

        'sidebar' => [
            'dashboard' => 'Dasbor',
            'general' => 'Navigasi',
            'history' => 'Riwayat',
            'system' => 'Sistem',
            'notification' => 'Notifikasi',
            'setting' => 'Setting',
        ],
    ],

    'frontend' => [
        'sidebar' => [
            'dashboard' => 'Dashboard',
            'general' => 'Navigasi',
            'history' => 'Riwayat',
            'system' => 'Sistem',
            'notification' => 'Notifikasi',
        ],
    ],

    'language-picker' => [
        'language' => 'Bahasa',
        /*
         * Add the new language to this array.
         * The key should have the same language code as the folder name.
         * The string should be: 'Language-name-in-your-own-language (Language-name-in-English)'.
         * Be sure to add the new language in alphabetical order.
         */
        'langs' => [
            // 'ar' => 'Arabic',
            // 'az' => 'Azerbaijan',
            // 'zh' => 'Chinese Simplified',
            // 'zh-TW' => 'Chinese Traditional',
            // 'da' => 'Danish',
            // 'de' => 'German',
            // 'el' => 'Greek',
            'en' => 'English',
            // 'es' => 'Spanish',
            // 'fa' => 'Persian',
            // 'fr' => 'French',
            // 'he' => 'Hebrew',
            'id' => 'Bahasa Indonesia',
            // 'it' => 'Italian',
            // 'ja' => 'Japanese',
            // 'nl' => 'Dutch',
            // 'no' => 'Norwegian',
            // 'pt_BR' => 'Brazilian Portuguese',
            // 'ru' => 'Russian',
            // 'sv' => 'Swedish',
            // 'th' => 'Thai',
            // 'tr' => 'Turkish',
            // 'uk' => 'Ukrainian',
        ],
    ],
];
