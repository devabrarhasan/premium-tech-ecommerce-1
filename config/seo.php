<?php

declare(strict_types=1);

/**
 * SEO & Search Engine Configuration
 * Phase 13 — Step 41 (PRD Sections 104, 105, 107)
 */

return [
    'site_title' => env('SEO_SITE_TITLE', 'Nexora — Flagship Audio & Premium Tech'),
    'meta_description' => env('SEO_META_DESCRIPTION', 'Nexora curated high-performance technology store. Shop flagship laptops, smartphones, acoustics, and accessories with official warranty and rapid delivery.'),
    'google_verification_code' => env('SEO_GOOGLE_VERIFICATION', 'google-site-verification-premium-tech-token'),
    'canonical_base_url' => env('APP_URL', 'http://localhost/premium-tech-ecommerce-1'),
    'og_default_image' => '/assets/images/og-default.jpg',
    'robots_indexing' => env('SEO_ROBOTS', 'index, follow'),
];
