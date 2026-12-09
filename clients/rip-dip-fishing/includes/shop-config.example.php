<?php

declare(strict_types=1);

/**
 * Copy to shop-config.php and fill in Square sandbox (or production) credentials.
 * shop-config.php is gitignored — never commit real tokens.
 *
 * With token left as REPLACE_ME, the shop runs in demo mode:
 *   - Catalog loads from seed/catalog.php via bin/seed-local.php
 *   - Checkout creates a local demo order (no Square charge)
 */

$root = dirname(__DIR__);

return [
    'site_name' => 'Rip Dip Fishing',
    'site_url' => 'http://localhost/webstar-business-solutions/clients/rip-dip-fishing',
    'site_email' => 'hello@ripdipfishing.com',
    'owner_email' => 'hello@ripdipfishing.com',
    'owner_email_cc' => [
        'ian@webstarbusinessservices.com',
    ],
    'support_phone' => '(248) 904-9289',

    'sqlite_path' => $root . '/data/shop.sqlite',

    'square_application_id' => 'REPLACE_ME',
    'square_token' => 'REPLACE_ME',
    'square_environment' => 'sandbox', // sandbox | production
    'square_location_id' => 'REPLACE_ME',
    'square_webhook_signature_key' => 'REPLACE_ME',
    'square_webhook_notification_url' => 'https://ripdipfishing.com/square-webhook.php',
    'square_tax_name' => 'Michigan Sales Tax',

    'gift_card_purchase_url' => '',

    'shipping_flat_cents' => 1100,
    'shipping_free_over_cents' => 0,
    'pickup_enabled' => true,
    'pickup_label' => 'Local pickup — Commerce Township, MI',

    'mail_from' => 'noreply@ripdipfishing.com',
    'mail_from_name' => 'Rip Dip Fishing',
    'smtp' => null,
    // 'smtp' => [
    //     'host' => 'smtp.gmail.com',
    //     'port' => 587,
    //     'user' => 'your@gmail.com',
    //     'pass' => 'app-password-here',
    //     'secure' => 'tls',
    // ],

    // Admin password: change-me — generate with: php -r "echo password_hash('yourpass', PASSWORD_DEFAULT);"
    'admin_password_hash' => '$2y$10$CBElXXaApao1HDCAATr6f.kz2qhVezOI3uVg1pewEFN08e/xR7lBq',

    'order_print_hmac_secret' => 'REPLACE_ME',
    'admin_totp_secret' => '',

    'low_stock_threshold' => 5,
    'currency' => 'USD',
    'timezone' => 'America/Detroit',

    'demo_mode' => false,

    'line_note_required_slugs' => [],
];
