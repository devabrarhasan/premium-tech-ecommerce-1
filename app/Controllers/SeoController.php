<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;

/**
 * SEO Controller
 * Phase 13 — Step 41 (PRD Sections 104, 105, 107)
 * 
 * Handles dynamic XML sitemap generation (/sitemap.xml) and robots crawler directives (/robots.txt).
 */
class SeoController extends Controller
{
    private ProductRepository $productRepository;
    private CategoryRepository $categoryRepository;

    public function __construct(
        ?ProductRepository $productRepository = null,
        ?CategoryRepository $categoryRepository = null
    ) {
        $this->productRepository = $productRepository ?? new ProductRepository();
        $this->categoryRepository = $categoryRepository ?? new CategoryRepository();
    }

    /**
     * Generate dynamic XML sitemap.
     */
    public function sitemap(Request $request): Response
    {
        $baseUrl = seo()->getBaseUrl();
        $now = date('Y-m-d');

        $urls = [];

        // 1. Primary Storefront Static Pages
        $urls[] = [
            'loc' => $baseUrl . '/',
            'lastmod' => $now,
            'changefreq' => 'daily',
            'priority' => '1.0',
        ];
        $urls[] = [
            'loc' => $baseUrl . '/products',
            'lastmod' => $now,
            'changefreq' => 'daily',
            'priority' => '0.9',
        ];
        $urls[] = [
            'loc' => $baseUrl . '/deals',
            'lastmod' => $now,
            'changefreq' => 'daily',
            'priority' => '0.8',
        ];

        // 2. Active Categories
        try {
            $categories = $this->categoryRepository->getAllWithParents(['status' => 'active']);
            foreach ($categories as $cat) {
                $catSlug = is_array($cat) ? ($cat['slug'] ?? null) : ($cat->slug ?? null);
                if (empty($catSlug)) {
                    continue;
                }

                $updatedAt = is_array($cat) ? ($cat['updated_at'] ?? null) : ($cat->updated_at ?? null);
                $lastmod = !empty($updatedAt) ? date('Y-m-d', strtotime((string) $updatedAt)) : $now;

                $urls[] = [
                    'loc' => $baseUrl . '/category/' . urlencode((string) $catSlug),
                    'lastmod' => $lastmod,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        } catch (\Throwable $e) {
            // Non-blocking fallback
        }

        // 3. Published Active Products (Strictly adhering to <= 50 commercial cap)
        try {
            $products = $this->productRepository->getAllWithRelations([
                'status' => 'published',
                'published_only' => true,
            ], 50, 0);

            foreach ($products as $prod) {
                $prodSlug = is_array($prod) ? ($prod['slug'] ?? null) : ($prod->slug ?? null);
                if (empty($prodSlug)) {
                    continue;
                }

                $updatedAt = is_array($prod) ? ($prod['updated_at'] ?? null) : ($prod->updated_at ?? null);
                $lastmod = !empty($updatedAt) ? date('Y-m-d', strtotime((string) $updatedAt)) : $now;

                $urls[] = [
                    'loc' => $baseUrl . '/product/' . urlencode((string) $prodSlug),
                    'lastmod' => $lastmod,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        } catch (\Throwable $e) {
            // Non-blocking fallback
        }

        // Render XML string
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            if (!empty($item['lastmod'])) {
                $xml .= '    <lastmod>' . htmlspecialchars($item['lastmod'], ENT_XML1, 'UTF-8') . "</lastmod>\n";
            }
            if (!empty($item['changefreq'])) {
                $xml .= '    <changefreq>' . htmlspecialchars($item['changefreq'], ENT_XML1, 'UTF-8') . "</changefreq>\n";
            }
            if (!empty($item['priority'])) {
                $xml .= '    <priority>' . htmlspecialchars($item['priority'], ENT_XML1, 'UTF-8') . "</priority>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return new Response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'X-Robots-Tag' => 'noindex', // Sitemaps themselves don't need to be indexed as web pages
        ]);
    }

    /**
     * Generate dynamic robots.txt directives.
     */
    public function robots(Request $request): Response
    {
        $baseUrl = seo()->getBaseUrl();

        $content = "User-agent: *\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /account/\n";
        $content .= "Disallow: /checkout\n";
        $content .= "Disallow: /payment/\n";
        $content .= "Disallow: /cart\n";
        $content .= "Disallow: /api/\n";
        $content .= "Allow: /\n\n";
        $content .= "Sitemap: {$baseUrl}/sitemap.xml\n";

        return new Response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }
}
