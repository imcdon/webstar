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
                'Hosting',
                'Domain management',
                'Uptime monitoring',
                'Security practices',
                '90 minutes of content edits per month',
                'Phone and text support',
                'Google Search Console',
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
                'Hosting',
                'Domain management',
                'Uptime monitoring',
                'Security practices',
                '180 minutes of content edits per month',
                'Google Analytics',
                'Google Search Console',
                'Phone and text support',
            ],
            'badge' => '',
            'tier' => 2,
        ],
    ],
];