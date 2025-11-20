<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Exception Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used in Exceptions thrown throughout the system.
    | Regardless where it is placed, a button can be listed here so it is easily
    | found in a intuitive way.
    |
    */

    'backend' => [
        'access' => [
            'roles' => [
                'already_exists' => 'Peran tersebut sudah ada. Pilihlah nama yang berbeda.',
                'cant_delete_admin' => 'Anda tidak dapat menhapus Peran Administrator.',
                'create_error' => 'Ada masalah saat membuat peran ini. Silakan coba lagi.',
                'delete_error' => 'Ada masalah saat menghapus peran ini. Silakan coba lagi.',
                'has_users' => 'Anda tidak dapat menghapus peran dengan Akun yang berkaitan.',
                'needs_permission' => 'Anda harus memilih setidaknya satu izin untuk peran ini.',
                'not_found' => 'Peran tersebut tidak ada.',
                'error_get_data' => 'Tidak dapat mengambil data peran.',
            ],

            'users' => [
                'already_confirmed' => 'user ini telah di konfirmasi.',
                'cant_confirm' => 'Terjadi kesalahan pada saat mengkonfirmasi akun.',
                'cant_deactivate_self' => 'Anda tidak dapat melakukan terhadap akun sendiri.',
                'cant_delete_admin' => 'anda tidak dapat menghapus super administrator.',
                'cant_delete_self' => 'Anda tidak dapat menghapus diri sendiri.',
                'cant_delete_own_session' => 'Anda tidak dapat menghapus sesi anda sendiri.',
                'cant_restore' => 'Akun ini tidak dihapus sehingga tidak dapat dikembalikan.',
                'cant_unconfirm_admin' => 'Anda tidak dapat un-confirm super administrator',
                'cant_unconfirm_self' => 'Anda tidak dapat un-confirm anda sendiri.',
                'create_error' => 'Ada masalah saat membuat Akun ini. Silakan coba lagi.',
                'delete_error' => 'Ada masalah saat menghapus Akun ini. Silakan coba lagi.',
                'delete_first' => 'Akun ini harus dihapus terlebih dahulu sebelum dapat dihancurkan secara permanen.',
                'email_error' => 'Alamat email milik Akun yang berbeda.',
                'mark_error' => 'Ada masalah saat memperbarui Akun ini. Silakan coba lagi.',
                'not_confirmed' => 'User ini belum di konfirmasi.',
                'not_found' => 'Akun tidak ditemukan.',
                'restore_error' => 'Ada masalah memulihkan Akun ini. Silakan coba lagi.',
                'role_needed_create' => 'Anda harus memilih setidaknya satu peran.',
                'role_needed' => 'Anda harus memilih setidaknya satu peran.',
                'social_delete_error' => 'Terjadi kesalahan dalam menghapus akun sosial dimaksud.',
                'update_error' => 'Ada masalah saat memperbarui Akun ini. Silakan coba lagi.',
                'update_password_error' => 'Ada masalah mengubah sandi Akun ini. Silakan coba lagi.',
                'error_get_data' => 'Tidak dapat mengambil data akun.',

                'session_wrong_driver' => 'Settingan Sesi anda harus diubah ke database untuk dapat menggunakan fitur ini.',
            ],
        ],
    ],

    'frontend' => [
        'auth' => [
            'confirmation' => [
                'already_confirmed' => 'Akun Anda sudah dikonfirmasi.',
                'confirm' => 'Konfirmasi akun Anda!',
                'created_confirm' => 'Akun Anda berhasil dibuat. Kami telah mengirim e-mail untuk konfirmasi akun Anda.',
                'created_pending' => 'Akun anda telah dibuat dan saat ini dalam antrian konfirmasi. Email akan dikirimkan jika permintaan anda telah disetujui.',
                'mismatch' => 'Kode konfirmasi Anda tidak cocok.',
                'not_found' => 'Kode konfirmasi tersebut tidak ditemukan.',
                'pending' => 'Akun anda belum mendapatkan persetujuan admin.',
                // 'resend'            => 'Akun Anda belum dikonfirmasi. Silakan klik link konfirmasi di e-mail Anda, atau <a href="'.route('frontend.auth.account.confirm.resend', ':user_id').'">klik disini</a> untuk mengirim ulang e-mail konfirmasi.',
                'resend' => 'Akun Anda belum dikonfirmasi. Silakan klik link konfirmasi di e-mail Anda.',
                'success' => 'Akun Anda telah berhasil dikonfirmasi!',
                'resent' => 'Sebuah e-mail konfirmasi baru telah dikirimkan ke alamat terkait.',

                'email_unconfirmed' => 'Akun Anda belum dikonfirmasi. Silakan klik link konfirmasi di e-mail Anda.',
            ],

            'deactivated' => 'Akun Anda telah dinonaktifkan.',
            'email_taken' => 'Alamat e-mail tersebut sudah terdaftar.',
            'username_taken' => 'Username tersebut sudah terdaftar.',

            'password' => [
                'change_mismatch' => 'Maaf, itu bukan sandi lama Anda.',
                'reset_problem' => 'Terjadi kesalahan mengatur ulang sandi anda. Silahkan coba kembali permintaan reset sandi.',
            ],

            'registration_disabled' => 'Pendaftaran user baru di nonaktifkan untuk saat ini.',
            'unable_to_authenticate' => 'Terjadi kesalahan pada proses authentikasi.',
            'user_not_found' => 'Akun tidak ditemukan',
        ],
    ],
];
