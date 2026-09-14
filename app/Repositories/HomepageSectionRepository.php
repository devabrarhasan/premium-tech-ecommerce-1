<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\HomepageSection;
use PDO;

class HomepageSectionRepository extends BaseRepository
{
    protected string $table = 'homepage_sections';
    protected ?string $modelClass = HomepageSection::class;

    /**
     * Get all homepage sections ordered by display sequence.
     *
     * @return array<int, array>
     */
    public function getAllSections(): array
    {
        $this->seedDefaultSectionsIfEmpty();

        $db = $this->getConnection();
        $stmt = $db->query("SELECT * FROM `homepage_sections` ORDER BY `sort_order` ASC, `id` ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $result = [];
        foreach ($rows as $row) {
            $model = new HomepageSection($row);
            $result[] = array_merge($row, [
                'id' => (int) $row['id'],
                'is_active' => (bool) $row['is_active'],
                'sort_order' => (int) $row['sort_order'],
                'content_data' => $model->getContentArray(),
            ]);
        }

        return $result;
    }

    /**
     * Get all active homepage sections keyed by section_key for storefront rendering.
     *
     * @return array<string, array>
     */
    public function getActiveSections(): array
    {
        $this->seedDefaultSectionsIfEmpty();

        $db = $this->getConnection();
        $stmt = $db->query("SELECT * FROM `homepage_sections` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $sections = [];
        foreach ($rows as $row) {
            $model = new HomepageSection($row);
            $sections[$row['section_key']] = array_merge($row, [
                'id' => (int) $row['id'],
                'is_active' => (bool) $row['is_active'],
                'sort_order' => (int) $row['sort_order'],
                'content_data' => $model->getContentArray(),
            ]);
        }

        return $sections;
    }

    /**
     * Find a single section by unique section key.
     */
    public function findByKey(string $key): ?array
    {
        $this->seedDefaultSectionsIfEmpty();

        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `homepage_sections` WHERE `section_key` = ? LIMIT 1");
        $stmt->execute([$key]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $model = new HomepageSection($row);
        return array_merge($row, [
            'id' => (int) $row['id'],
            'is_active' => (bool) $row['is_active'],
            'sort_order' => (int) $row['sort_order'],
            'content_data' => $model->getContentArray(),
        ]);
    }

    /**
     * Update section configuration and content.
     */
    public function updateSection(string $key, array $data): bool
    {
        $this->seedDefaultSectionsIfEmpty();

        $db = $this->getConnection();
        $section = $this->findByKey($key);
        if (!$section) {
            return false;
        }

        $title = isset($data['title']) ? (string) $data['title'] : $section['title'];
        $subtitle = isset($data['subtitle']) ? (string) $data['subtitle'] : $section['subtitle'];
        
        // Merge or replace content
        $content = $section['content_data'] ?? [];
        if (isset($data['content'])) {
            if (is_array($data['content'])) {
                $content = array_merge($content, $data['content']);
            } elseif (is_string($data['content'])) {
                $decoded = json_decode($data['content'], true);
                if (is_array($decoded)) {
                    $content = array_merge($content, $decoded);
                }
            }
        }

        $isActive = isset($data['is_active']) ? ((bool) $data['is_active'] ? 1 : 0) : ($section['is_active'] ? 1 : 0);
        $sortOrder = isset($data['sort_order']) ? (int) $data['sort_order'] : (int) $section['sort_order'];

        $stmt = $db->prepare("
            UPDATE `homepage_sections`
            SET `title` = ?,
                `subtitle` = ?,
                `content` = ?,
                `is_active` = ?,
                `sort_order` = ?,
                `updated_at` = NOW()
            WHERE `section_key` = ?
        ");

        return $stmt->execute([
            $title,
            $subtitle,
            json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $isActive,
            $sortOrder,
            $key,
        ]);
    }

    /**
     * Toggle section visibility.
     */
    public function toggleSection(string $key): bool
    {
        $this->seedDefaultSectionsIfEmpty();

        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `homepage_sections`
            SET `is_active` = CASE WHEN `is_active` = 1 THEN 0 ELSE 1 END,
                `updated_at` = NOW()
            WHERE `section_key` = ?
        ");
        return $stmt->execute([$key]);
    }

    /**
     * Update sort order for a sequence of section keys.
     *
     * @param string[] $orderedKeys
     */
    public function updateOrder(array $orderedKeys): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("UPDATE `homepage_sections` SET `sort_order` = ?, `updated_at` = NOW() WHERE `section_key` = ?");

        $db->beginTransaction();
        try {
            foreach ($orderedKeys as $idx => $key) {
                $stmt->execute([$idx + 1, $key]);
            }
            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * Seed default homepage sections if table is empty.
     */
    public function seedDefaultSectionsIfEmpty(): void
    {
        $db = $this->getConnection();
        $count = (int) $db->query("SELECT COUNT(*) FROM `homepage_sections`")->fetchColumn();
        if ($count > 0) {
            return;
        }

        $defaults = [
            [
                'section_key' => 'hero',
                'title' => 'Extreme Performance.<br><span class="gradient-text">Precision Engineered.</span>',
                'subtitle' => 'Next-Gen Tech Commerce: Curated flagship workstations, studio acoustics, and esports hardware. Delivered same-day in Dhaka with official distributor warranty and ZiniPay instant escrow checkout.',
                'content' => json_encode([
                    'badge_text' => 'Next-Gen Tech Commerce • 2026 Flagship Release',
                    'cta_primary_text' => 'Shop Flagship Rig',
                    'cta_primary_link' => '#featured',
                    'cta_secondary_text' => 'Explore Best Sellers',
                    'cta_secondary_link' => '#bestsellers',
                    'hero_image' => '',
                    'flagship_product_id' => null,
                ]),
                'is_active' => 1,
                'sort_order' => 1,
            ],
            [
                'section_key' => 'categories',
                'title' => 'Engineered Across Every Workflow',
                'subtitle' => 'Explore purpose-built workstations, mobile flagships, studio acoustics, and gaming peripherals.',
                'content' => json_encode([
                    'badge_text' => 'Hardware Categories',
                    'selected_category_ids' => [],
                    'max_display' => 6,
                ]),
                'is_active' => 1,
                'sort_order' => 2,
            ],
            [
                'section_key' => 'featured',
                'title' => 'Hand-Picked High-Performance Tech',
                'subtitle' => 'Curated tier-one devices for creators, software engineers, and competitive esports athletes.',
                'content' => json_encode([
                    'badge_text' => 'Flagship Highlights',
                    'selected_product_ids' => [],
                    'max_display' => 8,
                ]),
                'is_active' => 1,
                'sort_order' => 3,
            ],
            [
                'section_key' => 'promotion',
                'title' => 'Studio Pro Acoustics & Extreme Workstations',
                'subtitle' => 'Upgrade your creative workstation with genuine audiophile fidelity and multi-threaded compilation speed. Enjoy an instant ৳5,000 discount on your first flagship checkout.',
                'content' => json_encode([
                    'badge_text' => '⚡ Launch Deal • Limited Allocation',
                    'banner_image' => '',
                    'cta_text' => 'Claim Exclusive Deal →',
                    'cta_link' => '#featured',
                    'discount_highlight' => 'Instant ৳5,000 Off Orders Over ৳50,000',
                ]),
                'is_active' => 1,
                'sort_order' => 4,
            ],
            [
                'section_key' => 'bestsellers',
                'title' => 'Best Sellers in Bangladesh',
                'subtitle' => 'The most requested high-performance hardware selected by developers, creators, and studio producers.',
                'content' => json_encode([
                    'badge_text' => 'Community Favorites',
                    'max_display' => 8,
                ]),
                'is_active' => 1,
                'sort_order' => 5,
            ],
            [
                'section_key' => 'reviews',
                'title' => 'What Flagship Owners Say',
                'subtitle' => 'Real experiences from developers, digital creators, and studio producers across Bangladesh.',
                'content' => json_encode([
                    'badge_text' => 'Verified Feedback',
                    'selected_review_ids' => [],
                    'max_display' => 4,
                ]),
                'is_active' => 1,
                'sort_order' => 6,
            ],
            [
                'section_key' => 'why_us',
                'title' => 'The Gold Standard in Tech Commerce',
                'subtitle' => 'We eliminate gray-market uncertainty with certified manufacturer stock, transparent escrow, and rapid dispatch.',
                'content' => json_encode([
                    'badge_text' => 'Why Choose TechStore',
                ]),
                'is_active' => 1,
                'sort_order' => 7,
            ],
            [
                'section_key' => 'newsletter',
                'title' => 'Unlock Flagship Drops & Exclusive Perks',
                'subtitle' => 'Subscribe to get priority allocations on limited GPU drops, Apple Silicon arrivals, and an instant ৳5,000 welcome coupon.',
                'content' => json_encode([
                    'badge_text' => '📬 VIP Hardware Club',
                ]),
                'is_active' => 1,
                'sort_order' => 8,
            ],
        ];

        $stmt = $db->prepare("
            INSERT INTO `homepage_sections` (
                `section_key`, `title`, `subtitle`, `content`, `is_active`, `sort_order`, `updated_at`
            ) VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");

        foreach ($defaults as $d) {
            $stmt->execute([
                $d['section_key'],
                $d['title'],
                $d['subtitle'],
                $d['content'],
                $d['is_active'],
                $d['sort_order'],
            ]);
        }
    }
}
