<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Strings Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used in strings throughout the system.
    | Regardless where it is placed, a string can be listed here so it is easily
    | found in a intuitive way.
    |
    */

    'backend' => [
        'access' => [
            'users' => [
                'delete_user_confirm' => 'Apakah Anda yakin ingin menghapus Akun ini secara permanen? Di mana saja di aplikasi yang merujuk id Akun ini kemungkinan besar akan error. Lanjutkan risiko Anda sendiri. Ini tidak dapat dibatalkan.',
                'if_confirmed_off' => '(Jika konfirmasi dimatikan)',
                'restore_user_confirm' => 'Kembalikan Akun ini ke keadaan semula?',

                'no_deactivated' => 'Tidak ada Akun yang dinonaktifkan.',
                'no_deleted' => 'Tidak ada akun yang dihapus.',
            ],
        ],

        'dashboard' => [
            'title' => 'Dasbor Administrasi',
            'welcome' => 'Selamat Datang',
        ],

        'general' => [
            'all_rights_reserved' => 'Hak Cipta Dilindungi.',
            'are_you_sure' => 'Anda yakin?',
            'continue' => 'Lanjutjan',
            'member_since' => 'Anggota sejak',
            'minutes' => ' menit',
            'timeout' => 'Anda secara otomatis log out untuk alasan keamanan karena Anda tidak punya aktivitas dalam ',
            'search_placeholder' => 'Cari...',

            'see_all' => [
                'messages' => 'Lihat semua pesan',
                'notifications' => 'Lihat semua',
                'tasks' => 'Lihat semua tugas',
            ],

            'status' => [
                'online' => 'Online',
                'offline' => 'Offline',
            ],

            'you_have' => [
                'messages' => '{0} Anda tidak memiliki pesan|{1} Anda memiliki 1 pesan|[2,Inf] Anda memiliki :number pesan',
                'notifications' => '{0} Anda tidak memiliki notifikasi|{1} Anda memiliki 1 notifikasi|[2,Inf] Anda memiliki :number notifikasi',
                'tasks' => '{0} Anda tidak memiliki tugas|{1} Anda memiliki 1 tugas|[2,Inf] Anda memiliki :number tugas',
            ],
        ],

        'search' => [
            'empty' => 'Silahkan masukkan kata kunci.',
            'incomplete' => 'You must write your own search logic for this system.',
            'title' => 'Hasil Pencarian',
            'results' => 'Hasil pencarian untuk :query',
        ],

        'welcome' => 'Selamat Datang di Dasbor Administrasi',
    ],

    'emails' => [
        'auth' => [
            'account_confirmed' => 'Your account has been confirmed.',
            'error' => 'Aduh!',
            'greeting' => 'Halo!',
            'regards' => 'Salam,',
            'trouble_clicking_button' => 'Jika Anda mengalami kesulitan mengklik tombol ":action_text", copy dan paste URL di bawah ini ke browser Anda:',
            'thank_you_for_using_app' => 'Terima kasih telah menggunakan aplikasi kami!',

            'password_reset_subject' => 'Ubah Sandi',
            'password_cause_of_email' => 'Anda menerima email ini karena kami menerima permintaan reset sandi untuk akun Anda.',
            'password_if_not_requested' => 'Jika Anda tidak meminta reset sandi, tidak ada tindakan lebih lanjut diperlukan.',
            'reset_password' => 'Klik di sini untuk reset sandi Anda',

            'click_to_confirm' => 'Klik di sini untuk mengkonfirmasi akun Anda:',
        ],

        'contact' => [
            'subject' => 'Pesan Baru dari pengunjung Web',
            'email_body_title' => 'Pengunjung telah mengisi formulir Kontak, dengan informasi detail sebagai berikut.',
        ],
    ],

    'frontend' => [
        'test' => 'Tes',

        'tests' => [
            'based_on' => [
                'permission' => 'Berdasarkan Izin - ',
                'role' => 'Berdasarkan Peran - ',
            ],

            'js_injected_from_controller' => 'Javascript Disuntikkan dari Controller',

            'using_blade_extensions' => 'Gunakan Ekstensi Blade',

            'using_access_helper' => [
                'array_permissions' => 'Menggunakan Access Helper dengan Array dari Nama Izin atau ID dimana Akun tidak harus memiliki semua.',
                'array_permissions_not' => 'Menggunakan Access Helper dengan Array dari Nama Izin atau ID dimana Akun tidak perlu memiliki semua.',
                'array_roles' => 'Menggunakan Access Helper dengan Array dari Nama Peran atau ID dimana Akun tidak harus memiliki semua.',
                'array_roles_not' => 'Menggunakan Access Helper dengan Array dari Nama Peran atau ID dimana Akun tidak perlu memiliki semua.',
                'permission_id' => 'Menggunakan Access Helper dengan ID Izin',
                'permission_name' => 'Menggunakan Access Helper dengan Nama Izin',
                'role_id' => 'Menggunakan Access Helper dengan ID Peran',
                'role_name' => 'Menggunakan Access Helper dengan Nama Peran',
            ],

            'view_console_it_works' => 'Lihat konsol, Anda akan melihat \'it works!\' yang datang dari FrontendController@index',
            'you_can_see_because' => 'Anda dapat melihat ini karena Anda memiliki peran \':role\'!',
            'you_can_see_because_permission' => 'Anda dapat melihat ini karena Anda memiliki izin \':permission\'!',
        ],

        'general' => [
            'joined' => 'Mulai Aktif',
        ],

        'user' => [
            'change_email_notice' => 'Jika anda mengubah alamat e-mail, maka anda akan logout, dan akan dapat login kembali setelah melakukan konfirmasi melalui link yang akan kami kirimkan ke alamat e-mail baru tersebut.',

            'change_username_notice' => 'Jika anda mengubah Username, maka anda akan logout. Silahkan login ulang menggunakan Username baru.',

            'username_changed_notice' => 'Jika anda mengubah Username, maka anda akan logout. Silahkan login ulang menggunakan Username baru.',

            'email_changed_notice' => 'Anda harus mengkonfirmasi alamat email untuk dapat melanjutkan login.',

            'profile_updated' => 'Profil berhasil diperbarui.',
            'profile_picture_updated' => 'Foto Profil berhasil diperbarui.',
            'password_updated' => 'Sandi berhasil diperbarui.',
            'phone_code_sent' => 'Kode konfirmasi baru telah dikirimkan.',
        ],

        'welcome' => 'Selamat Datang di Dashboard Akun.',
        'welcome_to' => 'Selamat Datang di :place',
        'dashboard' => [
            'title' => 'Dashboard Akun',
            'welcome' => 'Selamat Datang',
        ],
    ],
];
