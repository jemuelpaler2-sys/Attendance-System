<?php

declare(strict_types=1);

return [
    'environment' => 'online',
    'debug' => false,
    'db' => [
        'host' => 'sqlXXX.infinityfree.com',
        'port' => '3306',
        'name' => 'if0_XXXXXXXX_attendance_db',
        'user' => 'if0_XXXXXXXX',
        'pass' => 'CHANGE_ME',
    ],
    /*
     * Verified school privacy contact details shown on privacy-policy.php.
     * Leave blank until confirmed; empty fields are hidden from the page.
     * Set last_updated only after the school approves this policy (YYYY-MM-DD).
     */
    'privacy' => [
        'last_updated'   => '',
        'contact_office' => '',
        'contact_email'  => '',
        'contact_phone'  => '',
        'contact_address' => '',
        'dpo_name'       => '',
    ],
];
