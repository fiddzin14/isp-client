<?php

return [
    'general' => [
        'success' => 'Sukses',
        'warning' => 'Peringatan',
        'error' => 'Galat',
        'danger' => 'Awas',
        'message' => 'Pesan',
        'info' => 'Info',
    ],

    'system' => [
        'error500' => 'Server Error, Mohon hubungin team developer untuk informasi lebih lanjut.'
    ],

    'backend' => [
        'roles' => [
            'created' => 'Peran telah berhasil dibuat.',
            'deleted' => 'Peran telah berhasil dihapus.',
            'updated' => 'Peran telah berhasil diperbarui.',

            'modal' => [
                'delete' => [
                    'title' => 'Konfirmasi penghapusan Peran',
                    'text' => 'Yakin akan <span class="label label-danger">MENGHAPUS</span> peran ini?',
                    'error' => 'Peran tidak dapat dihapus!',
                ],
            ],
        ],

        'users' => [
            'cant_resend_confirmation' => 'Aplikasi saat ini menerapkan persetujuan Akun secara manual.',
            'confirmation_email' => 'Sebuah e-mail konfirmasi baru telah dikirim ke alamat bersangkutan.',
            'confirmed' => 'Akun telah berhasil dikonfirmasi.',
            'created' => 'Akun telah berhasil dibuat.',
            'deleted' => 'Akun telah berhasil dihapus.',
            'delete_failed' => 'Akun tidak dapat dihapus.',
            'deleted_permanently' => 'Akun telah dihapus secara permanen.',
            'restored' => 'Akun telah berhasil direstorasi.',
            'session_cleared' => 'Sesi Akun telah dibersihkan.',
            'social_deleted' => 'Akun sosial telah dihapus',
            'unconfirmed' => 'user telah di un-confirm',
            'updated' => 'Akun telah berhasil diperbarui.',
            'updated_password' => 'Sandi Akun telah berhasil diperbarui.',

            'modal' => [
                'delete' => [
                    'title' => 'Konfirmasi penghapusan Akun',
                    'text' => 'Yakin akan <span class="label label-danger">MENGHAPUS</span> Akun ini?',
                    'error' => 'Akun ini tidak dapat dihapus!',
                ],
            ],
        ],
    ],

    'frontend' => [
        'contact' => [
            'sent' => 'Pesan anda telah kami terima akan dibalas dengan segera. Terima Kasih.',
        ],
    ],
];
