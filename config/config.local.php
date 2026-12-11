<?php

declare(strict_types=1);

return [
    'environment' => 'local',
    'debug' => true,
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'attendance_db',
        'user' => 'root',
        'pass' => '',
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
