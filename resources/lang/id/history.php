<?php

return [
    /*
    |--------------------------------------------------------------------------
    | History Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain strings associated to the
    | system adding lines to the history table.
    |
    */

    'backend' => [
        'none' => 'Tak ada riwayat.',
        'none_for_type' => 'Tak ada riwayat jenis ini.',
        'none_for_entity' => 'Tak ada riwayat untuk :entity ini.',
        'recent_history' => 'Riwayat Terbaru',

        'roles' => [
            'created' => 'peran dibuat',
            'deleted' => 'peran dihapus',
            'updated' => 'peran diperbarui',
        ],
        'users' => [
            'changed_password' => 'sandi dirubah untuk Akun',
            'confirmed' => 'Akun dikonfirmasi',
            'created' => 'Akun dibuat',
            'deactivated' => 'Akun dinonaktifkan',
            'deleted' => 'Akun dihapus',
            'deleted_social' => 'deleted social account',
            'permanently_deleted' => 'Akun dihapus permanen',
            'updated' => 'Akun diperbarui',
            'unconfirmed' => 'membatalkan konfirmasi Akun',
            'reactivated' => 'Akun diaktifkan ulang',
            'restored' => 'Akun direstorasi',

            //additional
            'new_registration' => 'Pendaftaran User baru',
            'new_registration_summary' => ':name telah mendaftar.',
            'new_registration_detail' => 'User baru dengan nama: :name telah mendaftar pada :date.',
            'confirmed_mail' => 'E-Mail telah dikonfirmasi oleh user',
            'confirmed_phone' => 'Nomor HP telah dikonfirmasi oleh user',
            'activated' => 'User telah aktif',
            'activation_summary' => ':name telah aktif.',
            'activation_detail' => 'User :name telah aktif pada :date.',

            'reset_pin' => 'Permintaan reset PIN',
            'reset_pin_summary' => ':name meminta reset PIN.',
            'reset_pin_detail' => 'Kami telah menerima permintaan Kode reset PIN. Berikut Kodenya: :token. Ini bukan PIN baru anda, gunakan kode ini pada aplikasi..',
        ],
    ],
];
