<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Labels Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used in labels throughout the system.
    | Regardless where it is placed, a label can be listed here so it is easily
    | found in a intuitive way.
    |
    */

    'auth' => [
        'login_button' => 'Login',
        'remember_me' => 'Ingat Sesi saya',
        'login_with' => 'Login dengan :social_media',

        'register_button' => 'Daftar',

        'passwords' => [
            'forgot_password' => 'Lupa Password?',

            'reset_password_button' => 'Reset Password',
            'send_password_reset_link_button' => 'Kirim Link Reset Password',
        ],
    ],

    'general' => [
        'all' => 'Semua',
        'yes' => 'Ya',
        'no' => 'Tidak',
        'custom' => 'Kustom',
        'actions' => 'Tindakan',
        'active' => 'Aktif',
        'buttons' => [
            'save' => 'Simpan',
            'update' => 'Perbarui',
            'verify' => 'Verifikasi',
        ],
        'hide' => 'Sembunyikan',
        'inactive' => 'Non-aktif',
        'none' => 'Tidak ada',
        'show' => 'Tunjukkan',
        'toggle_navigation' => 'Alihkan Navigasi',

        'enabled' => 'Aktif',
        'disabled' => 'Non-Aktif',
        'infomodaltitle' => 'Informasi',
        'select_status' => '- Pilih Status -',
        'select_user' => '- Pilih User -',

        'toolbar_btn_groups' => 'Toolbar dengan button groups',
        'more' => '....',
        'choose' => 'Pilih',
        'close' => 'Tutup',

        'request_new_code' => 'Kirim ulang Kode verifikasi',
        'phone_verified' => 'Telah diverifikasi',
        'phone_not_verified' => 'Belum diverifikasi',
    ],

    'backend' => [
        'access' => [
            'roles' => [
                'create' => 'Buat Peran',
                'edit' => 'Edit Peran',
                'management' => 'Peran',
                'index' => 'Indeks Peran',

                'table' => [
                    'number_of_users' => 'Jumlah Akun',
                    'permissions' => 'Izin',
                    'role' => 'Peran',
                    'sort' => 'Sortir',
                    'total' => 'total peran|total peran',
                ],
            ],

            'users' => [
                'active' => 'Akun Aktif',
                'all_permissions' => 'Semua Izin',
                'change_password' => 'Ubah Sandi',
                'change_password_for' => 'Ubah Sandi untuk :user',
                'create' => 'Buat Akun',
                'deactivated' => 'Akun Dinonaktifkan',
                'deleted' => 'Akun Dihapus',
                'edit' => 'Edit Akun',
                'management' => 'Akun',
                'no_permissions' => 'Tidak Ada Izin',
                'no_roles' => 'Tidak Ada Peran untuk Ditetapkan.',
                'permissions' => 'Izin',

                'user_actions' => 'Aksi Akun',

                'table' => [
                    'confirmed' => 'Dikonfirmasi',
                    'created' => 'Dibuat',
                    'email' => 'E-mail',
                    'username' => 'Username',
                    'phone' => 'Nomor HP',
                    'id' => 'ID',
                    'uuid' => 'UUID',
                    'last_updated' => 'Terakhir Diperbarui',
                    'name' => 'Nama',
                    'no_deactivated' => 'Tidak Ada Akun Dinonaktifkan',
                    'no_deleted' => 'Tidak Ada Akun Dihapus',
                    'roles' => 'Peran',
                    'site_id' => 'Client',
                    'social' => 'Social',
                    'total' => 'total Akun|total Akun',

                    'other_permissions' => 'Ijin lainnya',
                    'permissions' => 'Perijinan',
                    'abilities' => 'Kemampuan',
                ],

                'tabs' => [
                    'titles' => [
                        'overview' => 'Ikhtisar',
                        'history' => 'Riwayat',
                        'audit' => 'Audit Trail',
                    ],

                    'content' => [
                        'overview' => [
                            'avatar' => 'Avatar',
                            'confirmed' => 'E-mail Dikonfirmasi',
                            'phone_confirmed' => 'Telepon Dikonfirmasi',
                            'created_at' => 'Dibuat Pada',
                            'deleted_at' => 'Dihapus Pada',
                            'email' => 'E-mail',
                            'username' => 'Username',
                            'phone' => 'Mobile Phone Number',

                            'last_login_at' => 'Login terakhir',
                            'last_login_ip' => 'Alamat IP Terakhir',
                            'last_updated' => 'Update Terakhir',
                            'name' => 'Nama',
                            'first_name' => 'Nama Depan',
                            'last_name' => 'Lengkapnya',
                            'status' => 'Status',
                            'timezone' => 'Zona Waktu',
                        ],
                    ],
                ],

                'view' => 'Lihat Akun',
            ],
        ],
    ],

    'frontend' => [
        'auth' => [
            'login_box_title' => 'Login',
            'login_button' => 'Login',
            'login_with' => 'Login dengan :social_media',
            'register_box_title' => 'Daftar',
            'register_button' => 'Daftar',
            'remember_me' => 'Ingat Kredensial Saya',
            'register_sub_title' => 'Pendaftaran Akun baru anda.',
        ],

        'contact' => [
            'box_title' => 'Contact Us',
            'button' => 'Send Information',
        ],

        'passwords' => [
            'forgot_password' => 'Lupa Sandi Anda?',

            'reset_password_box_title' => 'Reset Sandi',
            'reset_password_button' => 'Reset Sandi',

            'send_password_reset_link_button' => 'Kirim Tautan Reset Sandi',

            'update_password_button' => 'Update Password',
            'expired_password_box_title' => 'Password anda telah kadaluarsa.',
            'reset_password_info' => 'Silahkan isi alamat e-mail anda, dan kami akan mengirimkan e-mail berisi tautan/link untuk instruksi selanjutnya.',
        ],

        'user' => [
            'passwords' => [
                'change' => 'Ubah Sandi',
            ],

            'profile' => [
                'avatar' => 'Avatar',
                'created_at' => 'Dibuat Pada',
                'edit_information' => 'Edit Informasi',
                'email' => 'E-mail',
                'username' => 'Username',
                'phone' => 'Nomor HP',
                'last_updated' => 'Terakhir diperbarui',
                'name' => 'Nama',
                'update_information' => 'Perbarui Informasi',
                'tabs' => [
                    'about' => 'Info',
                    'edit' => 'Edit Profil',
                    'change_password' => 'Ubah Sandi',
                    'verify_phone' => 'Verifikasi Nomor HP',
                ],
            ],
        ],
    ],
];
