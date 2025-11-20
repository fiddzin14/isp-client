<?php

return [
    'general' => [
        'success' => 'Success',
        'warning' => 'Warning',
        'error' => 'Error',
        'danger' => 'Danger',
        'info' => 'Info',
    ],

    'backend' => [
        'roles' => [
            'created' => 'The role was successfully created.',
            'deleted' => 'The role was successfully deleted.',
            'updated' => 'The role was successfully updated.',

            'modal' => [
                'delete' => [
                    'title' => 'Role Deletion Confirmation',
                    'text' => 'Are You sure want to <span class="label label-danger">DELETE</span> this role?',
                    'error' => 'Unable to delete this Role!',
                ],
            ],
        ],

        'users' => [
            'cant_resend_confirmation' => 'The application is currently set to manually approve users.',
            'confirmation_email' => 'A new confirmation e-mail has been sent to the address on file.',
            'confirmed' => 'The user was successfully confirmed.',
            'created' => 'The user was successfully created.',
            'deleted' => 'The user was successfully deleted.',
            'delete_failed' => 'user deletion was failed.',
            'deleted_permanently' => 'The user was deleted permanently.',
            'restored' => 'The user was successfully restored.',
            'session_cleared' => "The user's session was successfully cleared.",
            'social_deleted' => 'Social Account Successfully Removed',
            'unconfirmed' => 'The user was successfully un-confirmed',
            'updated' => 'The user was successfully updated.',
            'updated_password' => "The user's password was successfully updated.",

            'modal' => [
                'delete' => [
                    'title' => 'User Deletion Confirmation',
                    'text' => 'Are You sure want to <span class="label label-danger">DELETE</span> this user?',
                    'error' => 'Unable to delete this User!',
                ],
            ],
        ],
    ],

    'frontend' => [
        'contact' => [
            'sent' => 'Your information was successfully sent. We will respond back to the e-mail provided as soon as we can.',
        ],
    ],
];
