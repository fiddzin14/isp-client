<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'Akun tidak terdaftar atau password salah!',
    'throttle' => 'Terlalu banyak kesalahan login. Silahkan coba lagi dalam :seconds detik.',

    'general_error' => 'Anda tidak memiliki kewenangan.',
    'password_used' => 'Anda tidak dapat menggunakn password yang sudah pernah digunakan sebelumnya.',
    'socialite' => [
        'unacceptable' => 'Kami tidak menggunakan :provider untuk login.',
    ],
    'unknown' => 'Terjadi kesalahan yang tidak diketahui. Mungkin detar kurang ngupi ^^',

    'login_information' => '<a href=":link" class="text-success">Lupa Password?</a>',
    'register_information' => 'Anda belum mendaftar? klik <a href=":link" class="text-success">di sini</a> untuk mendaftar.',
    'clik_login_information' => 'Sudah ingat sandi anda? klik <a href=":link" class="text-success">di sini</a> untuk Login.',
    'register_agreement' => 'Dengan mendaftar, anda telah menyetujui <a href=":link_terms">Kebijakan Layanan</a> kami dan anda telah membaca <a href=":link_policy">Kebijakan Privasi</a>, termasuk <a href=":link_cookie">Kebijakan Cookie</a>.',
    'already_member_information' => 'Sudah mendaftar? klik <a href=":link" class="text-success">di sini</a> untuk Login.',
    'already_remember_information' => 'Sudah ingat? klik <a href=":link" class="text-success">di sini</a> untuk Login.',
    'back_to_login' => 'Silahkan klik <a href=":link" class="text-success">di sini</a> untuk Login.',

    'login_button' => 'Login',
    'login_box_title' => 'Login',
    'remember_me' => 'Ingat sesi Login saya',
    'login_with' => 'Login dengan :social_media',

    'register_sub_title' => 'Pendaftaran Akun baru anda.',

    'register_box_title' => 'Registrasi',
    'register_box_info' => 'Pendaftaran Akun baru anda.',
    'register_button' => 'Daftar',

    'reset_password_box_title' => 'Reset Password',
    'reset_password_box_info' => 'Silahkan input alamat E-mail, kemudian kami akan mengirimkan link untuk reset password.',

    'password_update_info' => 'Silahkan masukkan dan konfirmasi Password baru anda.',
    'password_used' => 'Password sudah pernah digunakan, silahkah coba yang lain.',

    'expired_password_box_title' => 'Password Kadaluarsa',
    'expired_password_box_info' => 'Password anda telah kadaluarsa. Anda harus mengubah password sebelum melanjutkan.',
    'expired_password_box_button' => 'Ubah Password',

    'verify_box_title' => 'Verifikasi alamat e-mail',
    'verify_box_info' => 'Silahkan cek e-mail dan klik link verifikasi sebelum melanjutkan.',
    // 'verify_resent_info' => 'If you did not receive the email, Click <a href="#" onclick="event.preventDefault();document.getElementById(\'resent_form\').submit();" class="text-success">here</a> to request another',
    'verify_resent_info' => 'Jika email tidak diterima, silahkan request yang baru.',
    // 'verify_resent_link' => 'click here to request another',

    'logout_success' => 'Log out sukses.',

    'confirmation' => [
        'already_confirmed' => 'Akun anda telah dikonfirmasi.',
        'confirm' => 'Konfirmasi Akun anda!',
        'created_confirm' => 'Akun anda telah berhasil dibuat.',
        'created_confirm_sms' => 'Akun anda telah berhasil dibuat. Silahkan cek SMS anda.',
        'created_confirm_email' => 'Kami telah mengirimkan e-mail untuk verifikasi.',
        'created_confirm_phone' => 'Kami telah mengirimkan SMS untuk mengkonfirmasi Nomor HP anda.',
        'confirm_sms_content' => 'Kode konfirmasi anda :code, berlaku hingga :time.',
        'confirm_sms_welcome' => 'Akun anda telah diaktifkan.',
        'confirm_sms_welcome_pin' => 'Akun anda telah diaktifkan. PIN anda adalah :pin, mohon tidak memberitahukan kepada orang lain, termasuk staff kami.',
        'expired' => 'Kode konfirmasi anda telah kadaluarsa, silahkan ajukan kode baru.',
        'created_pending' => 'Akun anda telah dibuat namun masih menunggu persetujuan. E-mail akan dikirim jika akun anda telah mendapatkan persetujuan.',
        'mismatch' => 'Kode Konfirmasi tidak cocok.',
        'not_found' => 'Kode Konfirmasi tidak ditemukan.',
        'pending' => 'Akun anda masih menunggu persetujuan.',
        'resend_sms' => 'Nomor HP anda belum di konfirmasi. Silahkan periksa SMS masuk.',
        'resend' => 'Akun anda belum dikonfirmasi. Silahkan cek kode konfirmasi pada e-mail anda.',
        'success' => 'Akun anda telah di aktifkan!',
        'success_email' => 'Alamat e-mail anda telah sukses dikonfirmasi',
        'success_phone' => 'Nomor HP anda telah sukses dikonfirmasi!',
        'resent' => 'Kode konfirmasi baru telah dikirimkan ke email anda.',
        'resent_sms' => 'Kode konfirmasi baru telah dikirimkan.',
        'woles_please' => 'Woles please.. silahkan coba lagi setelah pukul :time',
        'logged_out' => 'Anda telah berhasil logout',
        'reset_pin_code_sent' => 'Kami telah mengirimkan e-mail berisi kode rahasia untuk mengubah pin anda. berlaku hingga :time',
        'reset_pin_code_error' => 'Kode reset PIN tidak sesuai.',
        'reset_pin_success' => 'PIN telah sukses dirubah.',
        'phone_not_confirmed' => 'Nomor telepon/HP anda  belum dikonfirmasi.',
        'pin_time_expired' => 'Kode reset PIN telah kadaluarsa, silahkan ajukan permintaan kode baru.',
        'create_pin_success' => 'PIN berhasil di set.',
        'create_pin_error' => 'Gagal membuat PIN.',
        'error_pin_already_set' => 'PIN telah di set sebelumnya.',
        'your_pin_info' => 'PIN anda :pin. Mohon tidak memberitahukan kepada orang lain, termasuk staff kami.',
        'reset_pin_detail_sms' => 'Kode Reset PIN: :token. Ini BUKAN PIn baru anda. Gunakan kode ini pada aplikasi.',
        'welcome' => 'Selamat Datang di :app_name',
        'welcome_summary' => 'hai :name, Selamat Datang di :app_name.',
        'welcome_detail' => 'Akun anda atas nama: :name telah diaktifkan.',
        'welcome_detail_with_pin' => 'Akun anda atas nama: :name telah diaktifkan. Berikut PIN anda: :pin. Mohon tidak memberitahukan kepada orang lain, termasuk staff kami.',
    ],

    'deactivated' => 'Akun anda dinonaktifkan.',
    'email_taken' => 'Alamat e-mail sudah terdaftar.',

    'password' => [
        'change_mismatch' => 'Password lama tidak valid',
        'reset_problem' => 'Tidak dapat me-reset password anda. Silahkan ulangi permintaan reset password.',
        'password_updated' => 'Password berhasil di update.',
    ],

    'pin' => [
        'change_mismatch' => 'itu bukan PIN lama anda.',
        'pin_updated' => 'PIN telah di update',
    ],

    'registration_disabled' => 'Saat ini pendaftaran ditutup',
    'unable_to_authenticate' => 'Tidak dapat melakukan proses authentikasi',
    'user_not_found' => 'Akun tidak ditemukan',

    'user' => [
        'change_email_notice' => 'Jika anda mengubah alamat e-mail, maka anda akan logout, dan akan dapat login kembali setelah melakukan konfirmasi melalui link yang akan kami kirimkan ke alamat e-mail baru tersebut.',

        'change_username_notice' => 'Jika anda mengubah Username, maka anda akan logout. Silahkan login ulang menggunakan Username baru.',

        'username_changed_notice' => 'Jika anda mengubah Username, maka anda akan logout. Silahkan login ulang menggunakan Username baru.',

        'email_changed_notice' => 'Anda harus mengkonfirmasi alamat email untuk dapat melanjutkan login.',
        'email_changed_need_confirm_notice' => 'Anda harus mengkonfirmasi alamat email baru untuk kembali login.',

        'profile_updated' => 'Profil berhasil diperbarui.',
        'profile_picture_updated' => 'Foto Profil berhasil diperbarui.',
        'password_updated' => 'Sandi berhasil diperbarui.',
    ],
];
