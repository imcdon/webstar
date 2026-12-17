<?php

declare(strict_types=1);

/**
 * Webstar Hosting tiers (monthly). Copy placeholders where marked.
 */
return [
    'hosting' => [
        'base' => [
            'slug' => 'hosting-base',
            'title' => 'Base Hosting',
            'price' => '$50',
            'period' => 'per month',
            'summary' => '[Summary: Base Hosting]',
            'includes' => [
                'Hosting on Webstar’s managed server (or management of your own cPanel host)',
                'Daily backups with 30-day retention',
                'Uptime monitoring and SSL renewal',
                'PHP, security, and dependency updates',
                '120 minutes of content edits or small features per month',
                'Monthly Analytics and Search Console report in plain English',
                'Google Business Profile check and photo/post refresh',
                'Quarterly strategy call and conversion review',
                'Phone and text support during business hours',
            ],
            'badge' => '',
            'tier' => 1,
        ],
        'extended' => [
            'slug' => 'hosting-extended',
            'title' => 'Extended Hosting',
            'price' => '$100',
            'period' => 'per month',
            'summary' => '[Summary: Extended Hosting]',
            'includes' => [
                '[Include: Extended tier]',
                '[Include: live monitoring]',
                '[Include: additional monthly work time]',
            ],
            'badge' => '',
            'tier' => 2,
        ],
    ],
];