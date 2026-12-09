<?php

declare(strict_types=1);

/**
 * Fallback staging users when portal-clients.php is not reachable.
 * Keep hashes in sync with library/portal-clients.php.
 * Plaintext password lives in the password manager only.
 *
 * @return array<string, array<string, mixed>>
 */
return [
    'ripdip' => [
        'display_name' => 'Rip Dip Fishing',
        'role' => 'client',
        'password_hash' => '$2y$10$y5PVZaXOZLNBKM3dfgXJ2ugQdY4bruwOrqT26wKRKSOWjW.kmScRG',
        'projects' => [
            [
                'slug' => 'rip-dip-fishing',
                'title' => 'Rip Dip Fishing website',
                'status' => 'In progress',
                'local_path' => 'clients/rip-dip-fishing/',
                'staging_url' => 'https://webstarbusinessservices.com/clients/rip-dip-fishing/',
            ],
        ],
    ],
];
