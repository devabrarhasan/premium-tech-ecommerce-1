<?php

declare(strict_types=1);

use App\Core\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(PDO $db): void
    {
        // 1. Seed Categories
        $categories = [
            [
                'name' => 'Laptops & MacBooks',
                'slug' => 'laptops-macbooks',
                'description' => 'Apple Silicon M3/M4 & Intel Core Ultra flagship workstations.',
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=600&q=80',
                'is_featured' => 1,
                'status' => 'active',
                'sort_order' => 1,
            ],
            [
                'name' => 'Smartphones & Tablets',
                'slug' => 'smartphones-tablets',
                'description' => 'Flagship iPhone Pro, Samsung Galaxy Ultra & high-refresh tablets.',
                'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=600&q=80',
                'is_featured' => 1,
                'status' => 'active',
                'sort_order' => 2,
            ],
            [
                'name' => 'Studio Acoustics',
                'slug' => 'studio-acoustics',
                'description' => 'Audiophile DACs, studio monitors & high-resolution ANC headphones.',
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80',
                'is_featured' => 1,
                'status' => 'active',
                'sort_order' => 3,
            ],
            [
                'name' => 'Displays & Monitors',
                'slug' => 'displays-monitors',
                'description' => 'Dual QHD OLED, 240Hz esports panels & color-accurate creator screens.',
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=600&q=80',
                'is_featured' => 1,
                'status' => 'active',
                'sort_order' => 4,
            ],
            [
                'name' => 'Gaming & Peripherals',
                'slug' => 'gaming-peripherals',
                'description' => 'QMK/VIA custom mechanical keyboards & lightweight esports mice.',
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=600&q=80',
                'is_featured' => 1,
                'status' => 'active',
                'sort_order' => 5,
            ],
            [
                'name' => 'Power & Accessories',
                'slug' => 'power-accessories',
                'description' => 'High-wattage GaN desktop stations & Thunderbolt 4 docks.',
                'image' => 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?auto=format&fit=crop&w=600&q=80',
                'is_featured' => 1,
                'status' => 'active',
                'sort_order' => 6,
            ],
        ];

        $catStmt = $db->prepare("
            INSERT INTO `categories` (`name`, `slug`, `description`, `image`, `is_featured`, `status`, `sort_order`)
            VALUES (:name, :slug, :description, :image, :is_featured, :status, :sort_order)
            ON DUPLICATE KEY UPDATE 
                `name` = VALUES(`name`),
                `description` = VALUES(`description`),
                `image` = VALUES(`image`),
                `is_featured` = VALUES(`is_featured`),
                `status` = VALUES(`status`),
                `sort_order` = VALUES(`sort_order`)
        ");

        $catIds = [];
        foreach ($categories as $cat) {
            $catStmt->execute($cat);
            $catIdStmt = $db->prepare("SELECT id FROM `categories` WHERE `slug` = :slug");
            $catIdStmt->execute(['slug' => $cat['slug']]);
            $catIds[$cat['slug']] = (int) $catIdStmt->fetchColumn();
        }

        // 2. Seed Brands
        $brands = [
            ['name' => 'Apple', 'slug' => 'apple', 'website' => 'https://apple.com', 'is_featured' => 1, 'sort_order' => 1],
            ['name' => 'ASUS ROG', 'slug' => 'asus-rog', 'website' => 'https://rog.asus.com', 'is_featured' => 1, 'sort_order' => 2],
            ['name' => 'Sony', 'slug' => 'sony', 'website' => 'https://sony.com', 'is_featured' => 1, 'sort_order' => 3],
            ['name' => 'Samsung', 'slug' => 'samsung', 'website' => 'https://samsung.com', 'is_featured' => 1, 'sort_order' => 4],
            ['name' => 'Keychron', 'slug' => 'keychron', 'website' => 'https://keychron.com', 'is_featured' => 1, 'sort_order' => 5],
            ['name' => 'Razer', 'slug' => 'razer', 'website' => 'https://razer.com', 'is_featured' => 1, 'sort_order' => 6],
            ['name' => 'Anker', 'slug' => 'anker', 'website' => 'https://anker.com', 'is_featured' => 1, 'sort_order' => 7],
        ];

        $brandStmt = $db->prepare("
            INSERT INTO `brands` (`name`, `slug`, `website`, `is_featured`, `status`, `sort_order`)
            VALUES (:name, :slug, :website, :is_featured, 'active', :sort_order)
            ON DUPLICATE KEY UPDATE 
                `name` = VALUES(`name`),
                `website` = VALUES(`website`),
                `is_featured` = VALUES(`is_featured`),
                `sort_order` = VALUES(`sort_order`)
        ");

        $brandIds = [];
        foreach ($brands as $brand) {
            $brandStmt->execute($brand);
            $bIdStmt = $db->prepare("SELECT id FROM `brands` WHERE `slug` = :slug");
            $bIdStmt->execute(['slug' => $brand['slug']]);
            $brandIds[$brand['slug']] = (int) $bIdStmt->fetchColumn();
        }

        // 3. Seed Flagship Products (Under 50 Commercial Limit)
        $products = [
            [
                'name' => 'Apple MacBook Pro 16" M3 Max',
                'slug' => 'macbook-pro-16-m3-max',
                'sku' => 'MBP16-M3MAX-128',
                'category_slug' => 'laptops-macbooks',
                'brand_slug' => 'apple',
                'short_description' => 'Apple M3 Max chip with 16-core CPU, 40-core GPU, 128GB Unified Memory, and 2TB SSD.',
                'description' => 'Engineered for extreme creative workloads, 3D rendering, and software compilation. Features a Liquid Retina XDR display with 1600 nits peak brightness and up to 22 hours of battery life.',
                'price' => 449900.00,
                'sale_price' => 429900.00,
                'stock' => 12,
                'low_stock_threshold' => 3,
                'thumbnail' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',
                'status' => 'published',
                'is_featured' => 1,
                'is_bestseller' => 1,
                'rating' => 4.98,
                'reviews_count' => 34,
                'sales_count' => 89,
                'warranty' => '1 Year Apple Official Warranty',
            ],
            [
                'name' => 'ASUS ROG Zephyrus G16 (2026 OLED)',
                'slug' => 'asus-rog-zephyrus-g16',
                'sku' => 'ROG-G16-RTX5090',
                'category_slug' => 'laptops-macbooks',
                'brand_slug' => 'asus-rog',
                'short_description' => 'Intel Core Ultra 9, NVIDIA GeForce RTX 5090 16GB, 2.5K 240Hz OLED Display, 64GB DDR5.',
                'description' => 'Precision CNC aluminum chassis with slash lighting. Powered by the groundbreaking RTX 5090 GPU and ultra-vibrant ROG Nebula OLED 0.2ms display.',
                'price' => 385000.00,
                'sale_price' => 369000.00,
                'stock' => 8,
                'low_stock_threshold' => 2,
                'thumbnail' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=800&q=80',
                'status' => 'published',
                'is_featured' => 1,
                'is_bestseller' => 1,
                'rating' => 4.92,
                'reviews_count' => 22,
                'sales_count' => 65,
                'warranty' => '2 Years Asus Global Warranty',
            ],
            [
                'name' => 'Sony WH-1000XM5 Studio Headphones',
                'slug' => 'sony-wh-1000xm5-headphones',
                'sku' => 'SONY-WH1000XM5-BLK',
                'category_slug' => 'studio-acoustics',
                'brand_slug' => 'sony',
                'short_description' => 'Industry-leading noise cancellation with dual processors, 8 microphones, and 30-hour battery life.',
                'description' => 'Uncompromising acoustic fidelity powered by the Integrated Processor V1 and HD Noise Cancelling Processor QN1. Features Hi-Res Audio Wireless and Speak-to-Chat.',
                'price' => 39500.00,
                'sale_price' => 36500.00,
                'stock' => 25,
                'low_stock_threshold' => 5,
                'thumbnail' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
                'status' => 'published',
                'is_featured' => 1,
                'is_bestseller' => 1,
                'rating' => 4.95,
                'reviews_count' => 88,
                'sales_count' => 210,
                'warranty' => '1 Year Official Sony Warranty',
            ],
            [
                'name' => 'Apple iPhone 16 Pro Max (Titanium)',
                'slug' => 'iphone-16-pro-max-titanium',
                'sku' => 'IPH16PM-512-NAT',
                'category_slug' => 'smartphones-tablets',
                'brand_slug' => 'apple',
                'short_description' => 'Grade 5 titanium design, A18 Pro silicon chip, 48MP Fusion camera system, and Camera Control.',
                'description' => 'Featuring thinner borders and larger 6.9" Super Retina XDR display. Pro camera system with 5x Telephoto and 4K 120 fps Dolby Vision recording.',
                'price' => 189900.00,
                'sale_price' => 184500.00,
                'stock' => 15,
                'low_stock_threshold' => 4,
                'thumbnail' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=800&q=80',
                'status' => 'published',
                'is_featured' => 1,
                'is_bestseller' => 1,
                'rating' => 4.96,
                'reviews_count' => 54,
                'sales_count' => 140,
                'warranty' => '1 Year Apple International Warranty',
            ],
            [
                'name' => 'Samsung Odyssey OLED G9 49" Curved Display',
                'slug' => 'samsung-odyssey-oled-g9',
                'sku' => 'SAM-G9-OLED49',
                'category_slug' => 'displays-monitors',
                'brand_slug' => 'samsung',
                'short_description' => '49-inch Dual QHD Neo Quantum Processor Pro OLED with 240Hz refresh rate and 0.03ms response time.',
                'description' => 'Immerse yourself in infinite contrast with 1800R curved OLED display. VESA DisplayHDR True Black 400 and integrated CoreSync ambient lighting.',
                'price' => 195000.00,
                'sale_price' => null,
                'stock' => 6,
                'low_stock_threshold' => 2,
                'thumbnail' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=800&q=80',
                'status' => 'published',
                'is_featured' => 1,
                'is_bestseller' => 0,
                'rating' => 4.88,
                'reviews_count' => 19,
                'sales_count' => 42,
                'warranty' => '3 Years Samsung Official Warranty',
            ],
            [
                'name' => 'Keychron Q1 Pro Wireless Custom Keyboard',
                'slug' => 'keychron-q1-pro-wireless',
                'sku' => 'KEY-Q1PRO-KNOB',
                'category_slug' => 'gaming-peripherals',
                'brand_slug' => 'keychron',
                'short_description' => 'QMK/VIA wireless custom mechanical keyboard with CNC aluminum body and double-gasket design.',
                'description' => 'Full metal CNC 75% layout, hot-swappable Keychron K Pro Banana tactile switches, screw-in stabilizers, and South-facing RGB backlighting.',
                'price' => 24500.00,
                'sale_price' => 22000.00,
                'stock' => 18,
                'low_stock_threshold' => 5,
                'thumbnail' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=80',
                'status' => 'published',
                'is_featured' => 0,
                'is_bestseller' => 1,
                'rating' => 4.91,
                'reviews_count' => 41,
                'sales_count' => 98,
                'warranty' => '1 Year Keychron Warranty',
            ],
            [
                'name' => 'Razer Viper V3 Pro Esports Mouse',
                'slug' => 'razer-viper-v3-pro',
                'sku' => 'RZ-VIPER-V3PRO',
                'category_slug' => 'gaming-peripherals',
                'brand_slug' => 'razer',
                'short_description' => '54g ultra-lightweight esports wireless mouse with Focus Pro 35K Gen-2 Optical Sensor.',
                'description' => 'Engineered with top esports professionals. True 8000Hz wireless polling rate with HyperPolling Wireless Dongle included and Gen-3 Optical Switches.',
                'price' => 17500.00,
                'sale_price' => 15900.00,
                'stock' => 22,
                'low_stock_threshold' => 4,
                'thumbnail' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?auto=format&fit=crop&w=800&q=80',
                'status' => 'published',
                'is_featured' => 0,
                'is_bestseller' => 1,
                'rating' => 4.89,
                'reviews_count' => 36,
                'sales_count' => 115,
                'warranty' => '2 Years Razer Warranty',
            ],
            [
                'name' => 'Anker Prime 240W GaN Desktop Charger',
                'slug' => 'anker-prime-240w-gan',
                'sku' => 'ANK-240W-PRIME',
                'category_slug' => 'power-accessories',
                'brand_slug' => 'anker',
                'short_description' => '4-port 240W ultra-compact GaN fast charger with PowerIQ 4.0 and active temperature monitoring.',
                'description' => 'Charge 3 laptops and 1 smartphone simultaneously at full speed. Power up a 16-inch MacBook Pro to 50% in just 28 minutes.',
                'price' => 16500.00,
                'sale_price' => 14900.00,
                'stock' => 30,
                'low_stock_threshold' => 6,
                'thumbnail' => 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?auto=format&fit=crop&w=800&q=80',
                'status' => 'published',
                'is_featured' => 1,
                'is_bestseller' => 0,
                'rating' => 4.93,
                'reviews_count' => 27,
                'sales_count' => 76,
                'warranty' => '18 Months Anker Official Warranty',
            ],
        ];

        $prodStmt = $db->prepare("
            INSERT INTO `products` (
                `category_id`, `brand_id`, `name`, `slug`, `sku`, `short_description`, `description`,
                `price`, `sale_price`, `stock`, `low_stock_threshold`, `thumbnail`, `status`,
                `is_featured`, `is_bestseller`, `rating`, `reviews_count`, `sales_count`, `warranty`
            ) VALUES (
                :cat_id, :brand_id, :name, :slug, :sku, :short_desc, :desc,
                :price, :sale_price, :stock, :low_stock, :thumbnail, :status,
                :is_featured, :is_bestseller, :rating, :reviews_count, :sales_count, :warranty
            )
            ON DUPLICATE KEY UPDATE
                `category_id` = VALUES(`category_id`),
                `brand_id` = VALUES(`brand_id`),
                `name` = VALUES(`name`),
                `short_description` = VALUES(`short_description`),
                `description` = VALUES(`description`),
                `price` = VALUES(`price`),
                `sale_price` = VALUES(`sale_price`),
                `stock` = VALUES(`stock`),
                `low_stock_threshold` = VALUES(`low_stock_threshold`),
                `thumbnail` = VALUES(`thumbnail`),
                `status` = VALUES(`status`),
                `is_featured` = VALUES(`is_featured`),
                `is_bestseller` = VALUES(`is_bestseller`),
                `rating` = VALUES(`rating`),
                `reviews_count` = VALUES(`reviews_count`),
                `sales_count` = VALUES(`sales_count`),
                `warranty` = VALUES(`warranty`)
        ");

        $invStmt = $db->prepare("
            INSERT INTO `inventory` (`product_id`, `variant_id`, `sku`, `quantity`, `low_stock_threshold`, `status`)
            VALUES (:pid, NULL, :sku, :qty, :threshold, :status)
            ON DUPLICATE KEY UPDATE
                `quantity` = VALUES(`quantity`),
                `low_stock_threshold` = VALUES(`low_stock_threshold`),
                `status` = VALUES(`status`)
        ");

        $productIds = [];
        foreach ($products as $p) {
            $catId = $catIds[$p['category_slug']] ?? null;
            $brandId = $brandIds[$p['brand_slug']] ?? null;

            $prodStmt->execute([
                'cat_id' => $catId,
                'brand_id' => $brandId,
                'name' => $p['name'],
                'slug' => $p['slug'],
                'sku' => $p['sku'],
                'short_desc' => $p['short_description'],
                'desc' => $p['description'],
                'price' => $p['price'],
                'sale_price' => $p['sale_price'],
                'stock' => $p['stock'],
                'low_stock' => $p['low_stock_threshold'],
                'thumbnail' => $p['thumbnail'],
                'status' => $p['status'],
                'is_featured' => $p['is_featured'],
                'is_bestseller' => $p['is_bestseller'],
                'rating' => $p['rating'],
                'reviews_count' => $p['reviews_count'],
                'sales_count' => $p['sales_count'],
                'warranty' => $p['warranty'],
            ]);

            $pIdStmt = $db->prepare("SELECT id FROM `products` WHERE `sku` = :sku");
            $pIdStmt->execute(['sku' => $p['sku']]);
            $productId = (int) $pIdStmt->fetchColumn();
            $productIds[$p['sku']] = $productId;

            // Sync Inventory
            $invStatus = $p['stock'] <= 0 ? 'out_of_stock' : ($p['stock'] <= $p['low_stock_threshold'] ? 'low_stock' : 'in_stock');
            $invStmt->execute([
                'pid' => $productId,
                'sku' => $p['sku'],
                'qty' => $p['stock'],
                'threshold' => $p['low_stock_threshold'],
                'status' => $invStatus,
            ]);
        }

        // 4. Seed Verified Reviews (Social Proof)
        $reviews = [
            [
                'product_sku' => 'MBP16-M3MAX-128',
                'customer_name' => 'Tanvir Ahmed',
                'rating' => 5,
                'title' => 'Absolute Monster for 3D & Flutter Dev',
                'comment' => 'Received the sealed unit within 4 hours in Dhanmondi. Apple warranty verified on Apple Support site instantly. Unreal battery life and thermal stability.',
                'is_verified' => 1,
            ],
            [
                'product_sku' => 'SONY-WH1000XM5-BLK',
                'customer_name' => 'Dr. Nusrat Jahan',
                'rating' => 5,
                'title' => 'Silence in the middle of Dhaka traffic',
                'comment' => 'The noise cancellation is magical. ZiniPay bKash checkout was smooth with instant SMS confirmation. Genuine Sony distributor unit.',
                'is_verified' => 1,
            ],
            [
                'product_sku' => 'ROG-G16-RTX5090',
                'customer_name' => 'Fahim Rahman',
                'rating' => 5,
                'title' => 'OLED 240Hz is mind-blowing',
                'comment' => 'Black levels are true pitch black and gaming at 1440p ultra hits maximum frames without throttling. Best tech purchase of 2026.',
                'is_verified' => 1,
            ],
            [
                'product_sku' => 'KEY-Q1PRO-KNOB',
                'customer_name' => 'Shakil Mahmud',
                'rating' => 5,
                'title' => 'The acoustic thock is perfection',
                'comment' => 'Double-gasket aluminum body feels indestructible. VIA keymapping on macOS worked right out of the box. Super fast dispatch.',
                'is_verified' => 1,
            ],
        ];

        $reviewStmt = $db->prepare("
            INSERT INTO `reviews` (`product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`, `is_verified_purchase`, `status`)
            VALUES (:pid, NULL, :name, :rating, :title, :comment, :verified, 'approved')
        ");

        // Clear existing demo reviews to avoid duplicate inflation
        $db->exec("DELETE FROM `reviews` WHERE `user_id` IS NULL");

        foreach ($reviews as $rev) {
            $pId = $productIds[$rev['product_sku']] ?? null;
            if ($pId) {
                $reviewStmt->execute([
                    'pid' => $pId,
                    'name' => $rev['customer_name'],
                    'rating' => $rev['rating'],
                    'title' => $rev['title'],
                    'comment' => $rev['comment'],
                    'verified' => $rev['is_verified'],
                ]);
            }
        }

        // 5. Seed Subcategories (Hierarchy)
        $subcategories = [
            ['parent' => 'laptops-macbooks', 'name' => 'Pro Workstations', 'slug' => 'pro-workstations', 'sort' => 1],
            ['parent' => 'laptops-macbooks', 'name' => 'Gaming Laptops', 'slug' => 'gaming-laptops', 'sort' => 2],
            ['parent' => 'smartphones-tablets', 'name' => 'Flagship Phones', 'slug' => 'flagship-phones', 'sort' => 1],
            ['parent' => 'studio-acoustics', 'name' => 'ANC Headphones', 'slug' => 'anc-headphones', 'sort' => 1],
            ['parent' => 'displays-monitors', 'name' => 'Curved OLEDs', 'slug' => 'curved-oleds', 'sort' => 1],
            ['parent' => 'gaming-peripherals', 'name' => 'Custom Keyboards', 'slug' => 'custom-keyboards', 'sort' => 1],
            ['parent' => 'gaming-peripherals', 'name' => 'Esports Mice', 'slug' => 'esports-mice', 'sort' => 2],
        ];

        $subStmt = $db->prepare("
            INSERT INTO `categories` (`parent_id`, `name`, `slug`, `status`, `sort_order`)
            VALUES (:parent_id, :name, :slug, 'active', :sort)
            ON DUPLICATE KEY UPDATE `parent_id` = VALUES(`parent_id`), `name` = VALUES(`name`), `sort_order` = VALUES(`sort_order`)
        ");

        foreach ($subcategories as $sub) {
            $parentId = $catIds[$sub['parent']] ?? null;
            if ($parentId) {
                $subStmt->execute([
                    'parent_id' => $parentId,
                    'name' => $sub['name'],
                    'slug' => $sub['slug'],
                    'sort' => $sub['sort'],
                ]);
            }
        }

        // 6. Seed Technical Specifications for Dynamic Filtering
        $laptopCatId = $catIds['laptops-macbooks'] ?? null;
        if ($laptopCatId) {
            $specGroupStmt = $db->prepare("
                INSERT INTO `specification_groups` (`category_id`, `name`, `sort_order`)
                VALUES (:cid, 'Hardware Specifications', 1)
                ON DUPLICATE KEY UPDATE `sort_order` = VALUES(`sort_order`)
            ");
            $specGroupStmt->execute(['cid' => $laptopCatId]);

            $grpIdStmt = $db->prepare("SELECT id FROM `specification_groups` WHERE `category_id` = :cid AND `name` = 'Hardware Specifications'");
            $grpIdStmt->execute(['cid' => $laptopCatId]);
            $laptopGroupId = (int) $grpIdStmt->fetchColumn();

            if ($laptopGroupId) {
                $specFieldStmt = $db->prepare("
                    INSERT INTO `specification_fields` (`group_id`, `name`, `field_type`, `unit`, `is_filterable`, `sort_order`)
                    VALUES (:gid, :name, :type, :unit, 1, :sort)
                    ON DUPLICATE KEY UPDATE `is_filterable` = 1
                ");

                $specFieldStmt->execute(['gid' => $laptopGroupId, 'name' => 'Processor', 'type' => 'text', 'unit' => null, 'sort' => 1]);
                $specFieldStmt->execute(['gid' => $laptopGroupId, 'name' => 'Unified RAM', 'type' => 'text', 'unit' => 'GB', 'sort' => 2]);
                $specFieldStmt->execute(['gid' => $laptopGroupId, 'name' => 'Storage', 'type' => 'text', 'unit' => 'TB', 'sort' => 3]);

                // Map field IDs
                $getFieldId = function(string $name) use ($db, $laptopGroupId): int {
                    $s = $db->prepare("SELECT id FROM `specification_fields` WHERE `group_id` = :gid AND `name` = :name");
                    $s->execute(['gid' => $laptopGroupId, 'name' => $name]);
                    return (int) $s->fetchColumn();
                };

                $procFieldId = $getFieldId('Processor');
                $ramFieldId = $getFieldId('Unified RAM');
                $storageFieldId = $getFieldId('Storage');

                $prodSpecStmt = $db->prepare("
                    INSERT INTO `product_specifications` (`product_id`, `field_id`, `value`)
                    VALUES (:pid, :fid, :val)
                    ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)
                ");

                // MacBook Pro Specs
                $mbpId = $productIds['MBP16-M3MAX-128'] ?? null;
                if ($mbpId && $procFieldId && $ramFieldId && $storageFieldId) {
                    $prodSpecStmt->execute(['pid' => $mbpId, 'fid' => $procFieldId, 'val' => 'Apple M3 Max 16-Core']);
                    $prodSpecStmt->execute(['pid' => $mbpId, 'fid' => $ramFieldId, 'val' => '128GB']);
                    $prodSpecStmt->execute(['pid' => $mbpId, 'fid' => $storageFieldId, 'val' => '2TB SSD']);
                }

                // ROG G16 Specs
                $rogId = $productIds['ROG-G16-RTX5090'] ?? null;
                if ($rogId && $procFieldId && $ramFieldId && $storageFieldId) {
                    $prodSpecStmt->execute(['pid' => $rogId, 'fid' => $procFieldId, 'val' => 'Intel Core Ultra 9']);
                    $prodSpecStmt->execute(['pid' => $rogId, 'fid' => $ramFieldId, 'val' => '64GB']);
                    $prodSpecStmt->execute(['pid' => $rogId, 'fid' => $storageFieldId, 'val' => '2TB SSD']);
                }
            }

            // Display & Graphics Specification Group
            $db->prepare("
                INSERT INTO `specification_groups` (`category_id`, `name`, `sort_order`)
                VALUES (:cid, 'Display & Visuals', 2)
                ON DUPLICATE KEY UPDATE `sort_order` = VALUES(`sort_order`)
            ")->execute(['cid' => $laptopCatId]);

            $grp2Stmt = $db->prepare("SELECT id FROM `specification_groups` WHERE `category_id` = :cid AND `name` = 'Display & Visuals'");
            $grp2Stmt->execute(['cid' => $laptopCatId]);
            $displayGroupId = (int) $grp2Stmt->fetchColumn();

            if ($displayGroupId) {
                $specFieldStmt2 = $db->prepare("
                    INSERT INTO `specification_fields` (`group_id`, `name`, `field_type`, `unit`, `is_filterable`, `sort_order`)
                    VALUES (:gid, :name, :type, :unit, 1, :sort)
                    ON DUPLICATE KEY UPDATE `is_filterable` = 1
                ");
                $specFieldStmt2->execute(['gid' => $displayGroupId, 'name' => 'Screen Size', 'type' => 'text', 'unit' => 'inch', 'sort' => 1]);
                $specFieldStmt2->execute(['gid' => $displayGroupId, 'name' => 'Panel Type', 'type' => 'text', 'unit' => null, 'sort' => 2]);
                $specFieldStmt2->execute(['gid' => $displayGroupId, 'name' => 'Refresh Rate', 'type' => 'text', 'unit' => 'Hz', 'sort' => 3]);
                $specFieldStmt2->execute(['gid' => $displayGroupId, 'name' => 'Graphics Card', 'type' => 'text', 'unit' => null, 'sort' => 4]);

                $getFId2 = function(string $name) use ($db, $displayGroupId): int {
                    $s = $db->prepare("SELECT id FROM `specification_fields` WHERE `group_id` = :gid AND `name` = :name");
                    $s->execute(['gid' => $displayGroupId, 'name' => $name]);
                    return (int) $s->fetchColumn();
                };

                $szId = $getFId2('Screen Size');
                $panelId = $getFId2('Panel Type');
                $hzId = $getFId2('Refresh Rate');
                $gpuId = $getFId2('Graphics Card');

                if ($mbpId) {
                    if ($szId) $prodSpecStmt->execute(['pid' => $mbpId, 'fid' => $szId, 'val' => '16.2"']);
                    if ($panelId) $prodSpecStmt->execute(['pid' => $mbpId, 'fid' => $panelId, 'val' => 'Liquid Retina XDR (Mini-LED)']);
                    if ($hzId) $prodSpecStmt->execute(['pid' => $mbpId, 'fid' => $hzId, 'val' => '120Hz ProMotion']);
                    if ($gpuId) $prodSpecStmt->execute(['pid' => $mbpId, 'fid' => $gpuId, 'val' => '40-Core Apple GPU']);
                }

                if ($rogId) {
                    if ($szId) $prodSpecStmt->execute(['pid' => $rogId, 'fid' => $szId, 'val' => '16.0"']);
                    if ($panelId) $prodSpecStmt->execute(['pid' => $rogId, 'fid' => $panelId, 'val' => 'ROG Nebula OLED (2.5K)']);
                    if ($hzId) $prodSpecStmt->execute(['pid' => $rogId, 'fid' => $hzId, 'val' => '240Hz 0.2ms']);
                    if ($gpuId) $prodSpecStmt->execute(['pid' => $rogId, 'fid' => $gpuId, 'val' => 'NVIDIA GeForce RTX 5090 16GB']);
                }
            }
        }

        // 7. Seed Gallery Images for Flagship Products
        $imgStmt = $db->prepare("
            INSERT INTO `product_images` (`product_id`, `image_path`, `alt_text`, `sort_order`)
            VALUES (:pid, :path, :alt, :sort)
        ");

        $seedGallery = [
            'MBP16-M3MAX-128' => [
                ['https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1200&q=85', 'MacBook Pro 16 Front View', 1],
                ['https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?auto=format&fit=crop&w=1200&q=85', 'MacBook Pro 16 Profile & Ports', 2],
                ['https://images.unsplash.com/photo-1541807084-5c52b6b3adef?auto=format&fit=crop&w=1200&q=85', 'MacBook Pro Keyboard & Trackpad', 3],
                ['https://images.unsplash.com/photo-1531297484001-80022131f5a1?auto=format&fit=crop&w=1200&q=85', 'MacBook Pro Retina Display', 4],
            ],
            'ROG-G16-RTX5090' => [
                ['https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=1200&q=85', 'ROG Zephyrus G16 Gaming Laptop', 1],
                ['https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?auto=format&fit=crop&w=1200&q=85', 'ROG G16 Aluminum Chassis', 2],
                ['https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?auto=format&fit=crop&w=1200&q=85', 'ROG G16 RGB Keyboard', 3],
            ],
            'SONY-WH1000XM5-BLK' => [
                ['https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=85', 'Sony WH-1000XM5 Studio ANC', 1],
                ['https://images.unsplash.com/photo-1484704849700-f032a568e944?auto=format&fit=crop&w=1200&q=85', 'Sony Headphones Earcups Detail', 2],
                ['https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=1200&q=85', 'Sony Headphones Lifestyle', 3],
            ],
            'IPH16PM-512-NAT' => [
                ['https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=1200&q=85', 'iPhone 16 Pro Max Natural Titanium', 1],
                ['https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=1200&q=85', 'iPhone 16 Pro Max Camera Bump', 2],
            ],
        ];

        foreach ($seedGallery as $sku => $galleryList) {
            $pId = $productIds[$sku] ?? null;
            if ($pId) {
                // Remove existing
                $db->prepare("DELETE FROM `product_images` WHERE `product_id` = :pid")->execute(['pid' => $pId]);
                foreach ($galleryList as $item) {
                    $imgStmt->execute([
                        'pid' => $pId,
                        'path' => $item[0],
                        'alt' => $item[1],
                        'sort' => $item[2],
                    ]);
                }
            }
        }

        // 8. Seed Product Variants for Multi-Configuration Hardware
        $varStmt = $db->prepare("
            INSERT INTO `product_variants` (`product_id`, `name`, `sku`, `price`, `sale_price`, `stock`, `status`)
            VALUES (:pid, :name, :sku, :price, :sale_price, :stock, 'active')
        ");

        $seedVariants = [
            'MBP16-M3MAX-128' => [
                ['36GB RAM / 512GB SSD', 'MBP16-M3-36-512', 389000.00, null, 10],
                ['36GB RAM / 1TB SSD', 'MBP16-M3-36-1TB', 415000.00, 399000.00, 8],
                ['128GB RAM / 2TB SSD', 'MBP16-M3MAX-128', 449900.00, 429900.00, 12],
            ],
            'ROG-G16-RTX5090' => [
                ['32GB RAM / 1TB SSD (RTX 5080)', 'ROG-G16-RTX5080', 335000.00, 319000.00, 5],
                ['64GB RAM / 2TB SSD (RTX 5090)', 'ROG-G16-RTX5090', 385000.00, 369000.00, 8],
            ],
            'SONY-WH1000XM5-BLK' => [
                ['Midnight Black', 'SONY-WH1000XM5-BLK', 39500.00, 36500.00, 25],
                ['Platinum Silver', 'SONY-WH1000XM5-SLV', 39500.00, 36500.00, 15],
                ['Midnight Blue Special', 'SONY-WH1000XM5-BLU', 42000.00, null, 4],
            ],
        ];

        foreach ($seedVariants as $sku => $varList) {
            $pId = $productIds[$sku] ?? null;
            if ($pId) {
                $db->prepare("DELETE FROM `product_variants` WHERE `product_id` = :pid")->execute(['pid' => $pId]);
                foreach ($varList as $varItem) {
                    $varStmt->execute([
                        'pid' => $pId,
                        'name' => $varItem[0],
                        'sku' => $varItem[1],
                        'price' => $varItem[2],
                        'sale_price' => $varItem[3],
                        'stock' => $varItem[4],
                    ]);
                }
            }
        }

        // 9. Seed Additional Verified Customer Reviews
        $revStmt = $db->prepare("
            INSERT INTO `reviews` (`product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`, `is_verified_purchase`, `status`, `created_at`)
            VALUES (:pid, NULL, :name, :rating, :title, :comment, 1, 'approved', :created_at)
        ");

        $extraReviews = [
            'MBP16-M3MAX-128' => [
                ['Mahmudul Hasan', 5, 'Xcode build times cut in half', 'Compiling large Swift applications takes seconds now. The battery comfortably lasts 14 hours on a flight without plugging in.', '2026-08-15 14:30:00'],
                ['Sadia Karim', 4, 'Heavy but peak engineering', 'Display is the most color accurate panel I have worked on in Bangladesh. A bit weighty for daily backpack commuting, but performance makes up for it.', '2026-08-20 18:45:00'],
                ['Kamrul Islam', 5, 'Seamless bKash escrow checkout', 'Got the machine sealed with official Apple care registration. Very impressed by the prompt customer support.', '2026-09-01 10:15:00'],
            ],
            'ROG-G16-RTX5090' => [
                ['Arif Chowdhury', 5, 'Cyberpunk 2077 Path Tracing 100+ FPS', 'DLSS 3.5 + Frame Gen on this OLED is breathtaking. The vapor chamber cooling keeps temps under 78C under peak load.', '2026-08-28 22:10:00'],
                ['Zubair Hossain', 4, 'Fans get loud in Turbo mode', 'In performance mode it is whisper quiet, but in Turbo the fans definitely spin up. Frame rates are unbelievable though.', '2026-09-05 16:20:00'],
            ],
            'SONY-WH1000XM5-BLK' => [
                ['Mehedi Hasan', 5, 'Best ANC headset for remote work', 'Microphone voice isolation during client meetings is crystal clear even with background AC fan noise.', '2026-08-22 11:00:00'],
                ['Farzana Yeasmin', 5, 'Battery lasts for full weekly commute', 'Charges super fast via USB-C PD. Foldable case fits easily into laptop sleeve.', '2026-09-08 09:30:00'],
            ],
        ];

        foreach ($extraReviews as $sku => $rList) {
            $pId = $productIds[$sku] ?? null;
            if ($pId) {
                foreach ($rList as $rev) {
                    $revStmt->execute([
                        'pid' => $pId,
                        'name' => $rev[0],
                        'rating' => $rev[1],
                        'title' => $rev[2],
                        'comment' => $rev[3],
                        'created_at' => $rev[4],
                    ]);
                }
                // Recalculate metrics
                (new \App\Repositories\ReviewRepository())->recalculateProductRating($pId);
            }
        }
    }
}

