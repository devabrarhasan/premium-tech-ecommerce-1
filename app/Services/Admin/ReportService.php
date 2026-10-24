<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\Core\Database;
use PDO;

/**
 * Report and Analytics Aggregation Service
 * Phase 14 — Step 43 (PRD Sections 76, 100, 151 & Worklog Step 43)
 * 
 * Generates Revenue, Sales, Order, Product, Customer, and Inventory reports,
 * as well as Analytics Overview and RFC-4180 compliant CSV exports.
 */
class ReportService
{
    private ?PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db;
    }

    private function getDb(): PDO
    {
        if ($this->db === null) {
            $this->db = Database::getConnection();
        }
        return $this->db;
    }

    /**
     * 1. Revenue Report
     * Grouped by date with gross, discount, shipping, and net revenue.
     */
    public function getRevenueReport(array $filters = []): array
    {
        $db = $this->getDb();
        $startDate = !empty($filters['start_date']) ? $filters['start_date'] : date('Y-m-d', strtotime('-30 days'));
        $endDate = !empty($filters['end_date']) ? $filters['end_date'] : date('Y-m-d');
        $groupByFormat = ($filters['group_by'] ?? 'daily') === 'monthly' ? '%Y-%m' : '%Y-%m-%d';

        $sql = "SELECT DATE_FORMAT(`created_at`, '{$groupByFormat}') as `period`,
                       COUNT(*) as `orders_count`,
                       COALESCE(SUM(`subtotal`), 0) as `subtotal_sum`,
                       COALESCE(SUM(`discount_amount`), 0) as `discount_sum`,
                       COALESCE(SUM(`shipping_cost`), 0) as `shipping_sum`,
                       COALESCE(SUM(`total_amount`), 0) as `net_revenue`
                FROM `orders`
                WHERE `order_status` != 'cancelled'
                  AND DATE(`created_at`) >= :startDate
                  AND DATE(`created_at`) <= :endDate
                GROUP BY DATE_FORMAT(`created_at`, '{$groupByFormat}')
                ORDER BY `period` DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalGross = 0.0;
        $totalDiscounts = 0.0;
        $totalShipping = 0.0;
        $totalNet = 0.0;
        $totalOrders = 0;

        foreach ($rows as &$r) {
            $r['orders_count'] = (int) $r['orders_count'];
            $r['subtotal_sum'] = (float) $r['subtotal_sum'];
            $r['discount_sum'] = (float) $r['discount_sum'];
            $r['shipping_sum'] = (float) $r['shipping_sum'];
            $r['net_revenue'] = (float) $r['net_revenue'];
            $r['gross_revenue'] = $r['subtotal_sum'] + $r['shipping_sum'];

            $totalGross += $r['gross_revenue'];
            $totalDiscounts += $r['discount_sum'];
            $totalShipping += $r['shipping_sum'];
            $totalNet += $r['net_revenue'];
            $totalOrders += $r['orders_count'];
        }

        return [
            'rows' => $rows,
            'totals' => [
                'total_orders' => $totalOrders,
                'total_gross' => $totalGross,
                'gross_subtotal' => $totalGross - $totalShipping,
                'total_discounts' => $totalDiscounts,
                'total_shipping' => $totalShipping,
                'total_net' => $totalNet,
                'net_revenue' => $totalNet,
            ],
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'group_by' => ($filters['group_by'] ?? 'daily'),
            ],
        ];
    }

    /**
     * 2. Sales Report
     * Aggregated sales by product and category.
     */
    public function getSalesReport(array $filters = []): array
    {
        $db = $this->getDb();
        $startDate = !empty($filters['start_date']) ? $filters['start_date'] : date('Y-m-d', strtotime('-30 days'));
        $endDate = !empty($filters['end_date']) ? $filters['end_date'] : date('Y-m-d');

        // Check if order_items has sales records in the period
        $sql = "SELECT oi.product_id,
                       oi.product_name,
                       oi.sku,
                       c.name as category_name,
                       SUM(oi.quantity) as units_sold,
                       COALESCE(AVG(oi.price), 0) as avg_price,
                       COALESCE(SUM(oi.subtotal), 0) as total_sales
                FROM `order_items` oi
                JOIN `orders` o ON oi.order_id = o.id
                LEFT JOIN `products` p ON oi.product_id = p.id
                LEFT JOIN `categories` c ON p.category_id = c.id
                WHERE o.order_status != 'cancelled'
                  AND DATE(o.created_at) >= :startDate
                  AND DATE(o.created_at) <= :endDate
                GROUP BY oi.product_id, oi.product_name, oi.sku, c.name
                ORDER BY units_sold DESC, total_sales DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fallback: If no order items within specific date range, provide overall product sales
        if (empty($rows)) {
            $fallbackSql = "SELECT p.id as product_id,
                                   p.name as product_name,
                                   p.sku,
                                   c.name as category_name,
                                   COALESCE(p.sales_count, 0) as units_sold,
                                   COALESCE(p.sale_price, p.price) as avg_price,
                                   (COALESCE(p.sales_count, 0) * COALESCE(p.sale_price, p.price)) as total_sales
                            FROM `products` p
                            LEFT JOIN `categories` c ON p.category_id = c.id
                            WHERE p.status != 'archived' AND COALESCE(p.sales_count, 0) > 0
                            ORDER BY units_sold DESC";
            $rows = $db->query($fallbackSql)->fetchAll(PDO::FETCH_ASSOC);
        }

        $totalUnits = 0;
        $totalSales = 0.0;

        foreach ($rows as &$r) {
            $r['units_sold'] = (int) $r['units_sold'];
            $r['avg_price'] = (float) $r['avg_price'];
            $r['total_sales'] = (float) $r['total_sales'];

            $totalUnits += $r['units_sold'];
            $totalSales += $r['total_sales'];
        }

        return [
            'rows' => $rows,
            'totals' => [
                'total_units' => $totalUnits,
                'units_sold' => $totalUnits,
                'items_count' => count($rows),
                'total_sales' => $totalSales,
            ],
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ];
    }

    /**
     * 3. Order Report
     * Comprehensive order history with filters.
     */
    public function getOrderReport(array $filters = []): array
    {
        $db = $this->getDb();
        $startDate = !empty($filters['start_date']) ? $filters['start_date'] : date('Y-m-d', strtotime('-30 days'));
        $endDate = !empty($filters['end_date']) ? $filters['end_date'] : date('Y-m-d');
        $status = !empty($filters['status']) ? $filters['status'] : null;
        $paymentStatus = !empty($filters['payment_status']) ? $filters['payment_status'] : null;
        $paymentMethod = !empty($filters['payment_method']) ? $filters['payment_method'] : null;

        $where = ["DATE(o.created_at) >= :startDate", "DATE(o.created_at) <= :endDate"];
        $params = ['startDate' => $startDate, 'endDate' => $endDate];

        if ($status) {
            $where[] = "o.order_status = :status";
            $params['status'] = $status;
        }
        if ($paymentStatus) {
            $where[] = "o.payment_status = :paymentStatus";
            $params['paymentStatus'] = $paymentStatus;
        }
        if ($paymentMethod) {
            $where[] = "o.payment_method = :paymentMethod";
            $params['paymentMethod'] = $paymentMethod;
        }

        $whereClause = implode(' AND ', $where);

        $sql = "SELECT o.id,
                       o.order_number,
                       o.customer_name,
                       o.customer_email,
                       o.customer_phone,
                       o.shipping_district,
                       o.subtotal,
                       o.discount_amount,
                       o.shipping_cost,
                       o.total_amount,
                       o.payment_method,
                       o.payment_status,
                       o.order_status,
                       o.created_at,
                       (SELECT COUNT(*) FROM `order_items` WHERE `order_id` = o.id) as items_count
                FROM `orders` o
                WHERE {$whereClause}
                ORDER BY o.id DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalAmount = 0.0;
        $totalOrders = count($rows);

        foreach ($rows as &$r) {
            $r['total_amount'] = (float) $r['total_amount'];
            $r['subtotal'] = (float) $r['subtotal'];
            $r['discount_amount'] = (float) $r['discount_amount'];
            $r['shipping_cost'] = (float) $r['shipping_cost'];
            $r['items_count'] = (int) $r['items_count'];
            $totalAmount += $r['total_amount'];
        }

        return [
            'rows' => $rows,
            'totals' => [
                'total_orders' => $totalOrders,
                'total_amount' => $totalAmount,
            ],
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $status,
                'payment_status' => $paymentStatus,
                'payment_method' => $paymentMethod,
            ],
        ];
    }

    /**
     * 4. Product Report
     * Catalog performance, engagement, and ratings.
     */
    public function getProductReport(array $filters = []): array
    {
        $db = $this->getDb();
        $categoryId = !empty($filters['category_id']) ? (int) $filters['category_id'] : null;
        $status = !empty($filters['status']) ? $filters['status'] : null;

        $where = ["p.status != 'archived'"];
        $params = [];

        if ($categoryId) {
            $where[] = "p.category_id = :categoryId";
            $params['categoryId'] = $categoryId;
        }
        if ($status) {
            $where[] = "p.status = :status";
            $params['status'] = $status;
        }

        $whereClause = implode(' AND ', $where);

        $sql = "SELECT p.id,
                       p.name,
                       p.sku,
                       c.name as category_name,
                       p.price,
                       p.sale_price,
                       p.stock,
                       p.status,
                       COALESCE(p.views_count, 0) as views_count,
                       COALESCE(p.reviews_count, 0) as reviews_count,
                       COALESCE(p.rating, 0.00) as rating,
                       COALESCE(p.sales_count, 0) as sales_count,
                       (COALESCE(p.sales_count, 0) * COALESCE(p.sale_price, p.price)) as revenue
                FROM `products` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                WHERE {$whereClause}
                ORDER BY sales_count DESC, views_count DESC, p.id ASC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalViews = 0;
        $totalReviews = 0;
        $totalSales = 0;
        $totalRevenue = 0.0;

        foreach ($rows as &$r) {
            $r['price'] = (float) $r['price'];
            $r['sale_price'] = $r['sale_price'] !== null ? (float) $r['sale_price'] : null;
            $r['stock'] = (int) $r['stock'];
            $r['views_count'] = (int) $r['views_count'];
            $r['reviews_count'] = (int) $r['reviews_count'];
            $r['rating'] = (float) $r['rating'];
            $r['sales_count'] = (int) $r['sales_count'];
            $r['revenue'] = (float) $r['revenue'];

            $totalViews += $r['views_count'];
            $totalReviews += $r['reviews_count'];
            $totalSales += $r['sales_count'];
            $totalRevenue += $r['revenue'];
        }

        return [
            'rows' => $rows,
            'totals' => [
                'total_products' => count($rows),
                'total_views' => $totalViews,
                'total_reviews' => $totalReviews,
                'total_sales' => $totalSales,
                'total_revenue' => $totalRevenue,
            ],
            'filters' => [
                'category_id' => $categoryId,
                'status' => $status,
            ],
        ];
    }

    /**
     * 5. Customer Report
     * Customer spend, order frequency, and AOV.
     */
    public function getCustomerReport(array $filters = []): array
    {
        $db = $this->getDb();

        $sql = "SELECT u.id,
                       u.name,
                       u.email,
                       u.phone,
                       u.status,
                       u.created_at as registered_at,
                       COUNT(o.id) as orders_count,
                       COALESCE(SUM(CASE WHEN o.order_status != 'cancelled' THEN o.total_amount ELSE 0 END), 0) as total_spent,
                       MAX(o.created_at) as last_order_date
                FROM `users` u
                LEFT JOIN `orders` o ON u.id = o.user_id
                GROUP BY u.id, u.name, u.email, u.phone, u.status, u.created_at
                ORDER BY total_spent DESC, orders_count DESC, u.id ASC";

        $rows = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        $totalCustomers = count($rows);
        $totalSpendAll = 0.0;
        $payingCustomers = 0;

        foreach ($rows as &$r) {
            $r['orders_count'] = (int) $r['orders_count'];
            $r['total_spent'] = (float) $r['total_spent'];
            $r['aov'] = $r['orders_count'] > 0 ? round($r['total_spent'] / $r['orders_count'], 2) : 0.0;

            if ($r['orders_count'] > 0) {
                $payingCustomers++;
            }
            $totalSpendAll += $r['total_spent'];
        }

        return [
            'rows' => $rows,
            'totals' => [
                'total_customers' => $totalCustomers,
                'paying_customers' => $payingCustomers,
                'total_spent_all' => $totalSpendAll,
                'overall_aov' => $payingCustomers > 0 ? round($totalSpendAll / max(1, $payingCustomers), 2) : 0.0,
            ],
        ];
    }

    /**
     * 6. Inventory Report
     * Stock levels, thresholds, status classifications, and valuation.
     */
    public function getInventoryReport(array $filters = []): array
    {
        $db = $this->getDb();
        $stockStatus = $filters['stock_status'] ?? 'all';

        $sql = "SELECT p.id,
                       p.name,
                       p.sku,
                       c.name as category_name,
                       p.stock,
                       p.low_stock_threshold,
                       COALESCE(p.sale_price, p.price) as unit_price,
                       (p.stock * COALESCE(p.sale_price, p.price)) as valuation,
                       CASE
                           WHEN p.stock = 0 THEN 'out_of_stock'
                           WHEN p.stock <= p.low_stock_threshold THEN 'low_stock'
                           ELSE 'in_stock'
                       END as `condition`
                FROM `products` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                WHERE p.status != 'archived'";

        if ($stockStatus === 'low_stock') {
            $sql .= " AND p.stock > 0 AND p.stock <= p.low_stock_threshold";
        } elseif ($stockStatus === 'out_of_stock') {
            $sql .= " AND p.stock = 0";
        } elseif ($stockStatus === 'in_stock') {
            $sql .= " AND p.stock > p.low_stock_threshold";
        }

        $sql .= " ORDER BY p.stock ASC, valuation DESC";

        $rows = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        $totalUnits = 0;
        $totalValuation = 0.0;
        $lowStockCount = 0;
        $outOfStockCount = 0;

        foreach ($rows as &$r) {
            $r['stock'] = (int) $r['stock'];
            $r['low_stock_threshold'] = (int) $r['low_stock_threshold'];
            $r['unit_price'] = (float) $r['unit_price'];
            $r['valuation'] = (float) $r['valuation'];

            $totalUnits += $r['stock'];
            $totalValuation += $r['valuation'];

            if ($r['condition'] === 'low_stock') {
                $lowStockCount++;
            } elseif ($r['condition'] === 'out_of_stock') {
                $outOfStockCount++;
            }
        }

        return [
            'rows' => $rows,
            'totals' => [
                'total_products' => count($rows),
                'total_units' => $totalUnits,
                'total_valuation' => $totalValuation,
                'low_stock_count' => $lowStockCount,
                'out_of_stock_count' => $outOfStockCount,
            ],
            'filters' => [
                'stock_status' => $stockStatus,
            ],
        ];
    }

    /**
     * Store-wide Analytics Overview metrics.
     */
    public function getAnalyticsOverview(array $filters = []): array
    {
        $db = $this->getDb();

        $period = $filters['period'] ?? 'all';
        $startDate = $filters['start_date'] ?? '';
        $endDate = $filters['end_date'] ?? '';

        $dateCondition = "";
        $orderItemDateCondition = "";
        $params = [];

        if (!empty($startDate) && !empty($endDate)) {
            $dateCondition = " AND DATE(o.created_at) >= :startDate AND DATE(o.created_at) <= :endDate ";
            $orderItemDateCondition = " AND DATE(o2.created_at) >= :startDate AND DATE(o2.created_at) <= :endDate ";
            $params['startDate'] = $startDate;
            $params['endDate'] = $endDate;
        } elseif ($period === 'today') {
            $dateCondition = " AND DATE(o.created_at) = CURRENT_DATE() ";
            $orderItemDateCondition = " AND DATE(o2.created_at) = CURRENT_DATE() ";
        } elseif ($period === 'yesterday') {
            $dateCondition = " AND DATE(o.created_at) = SUBDATE(CURRENT_DATE(), 1) ";
            $orderItemDateCondition = " AND DATE(o2.created_at) = SUBDATE(CURRENT_DATE(), 1) ";
        } elseif ($period === '7d') {
            $dateCondition = " AND o.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) ";
            $orderItemDateCondition = " AND o2.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) ";
        } elseif ($period === '30d') {
            $dateCondition = " AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) ";
            $orderItemDateCondition = " AND o2.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) ";
        } elseif ($period === '90d') {
            $dateCondition = " AND o.created_at >= DATE_SUB(NOW(), INTERVAL 90 DAY) ";
            $orderItemDateCondition = " AND o2.created_at >= DATE_SUB(NOW(), INTERVAL 90 DAY) ";
        } elseif ($period === 'year') {
            $dateCondition = " AND YEAR(o.created_at) = YEAR(CURRENT_DATE()) ";
            $orderItemDateCondition = " AND YEAR(o2.created_at) = YEAR(CURRENT_DATE()) ";
        }

        // 1. Overall Metrics: Revenue, Orders, AOV, Gross, Discount, Shipping, Customers
        $sql = "SELECT COUNT(*) as total_orders, 
                       COALESCE(SUM(o.total_amount), 0) as total_revenue,
                       COALESCE(AVG(o.total_amount), 0) as avg_order_value,
                       COALESCE(SUM(o.subtotal), 0) as gross_subtotal,
                       COALESCE(SUM(o.discount_amount), 0) as total_discount,
                       COALESCE(SUM(o.shipping_cost), 0) as total_shipping,
                       COUNT(DISTINCT o.customer_email) as total_customers
                FROM `orders` o 
                WHERE o.`order_status` != 'cancelled' {$dateCondition}";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $overall = $stmt->fetch(PDO::FETCH_ASSOC) ?: [
            'total_orders' => 0, 'total_revenue' => 0, 'avg_order_value' => 0,
            'gross_subtotal' => 0, 'total_discount' => 0, 'total_shipping' => 0, 'total_customers' => 0
        ];

        // Total units sold from order_items
        $itemsSql = "SELECT COALESCE(SUM(oi.quantity), 0) as units_sold
                     FROM `order_items` oi
                     JOIN `orders` o ON oi.order_id = o.id
                     WHERE o.`order_status` != 'cancelled' {$dateCondition}";
        $itemStmt = $db->prepare($itemsSql);
        $itemStmt->execute($params);
        $totalUnitsSold = (int) $itemStmt->fetchColumn();

        // 2. Payment Method Distribution (ZiniPay vs COD)
        $paymentSql = "SELECT o.`payment_method`, COUNT(*) as cnt, COALESCE(SUM(o.total_amount), 0) as total_amount 
                       FROM `orders` o 
                       WHERE o.`order_status` != 'cancelled' {$dateCondition}
                       GROUP BY o.`payment_method`";
        $pStmt = $db->prepare($paymentSql);
        $pStmt->execute($params);
        $paymentRows = $pStmt->fetchAll(PDO::FETCH_ASSOC);

        $paymentDistribution = [
            'zinipay' => ['count' => 0, 'amount' => 0.0, 'percentage' => 0],
            'cod' => ['count' => 0, 'amount' => 0.0, 'percentage' => 0],
        ];
        $totalOrders = (int) $overall['total_orders'];

        foreach ($paymentRows as $pr) {
            $method = strtolower($pr['payment_method']);
            if (isset($paymentDistribution[$method])) {
                $paymentDistribution[$method]['count'] = (int) $pr['cnt'];
                $paymentDistribution[$method]['amount'] = (float) $pr['total_amount'];
                $paymentDistribution[$method]['percentage'] = $totalOrders > 0 
                    ? (int) round(((int) $pr['cnt'] / $totalOrders) * 100) 
                    : 0;
            }
        }
        // Balance rounding to ensure exact 100% when total orders > 0
        if ($totalOrders > 0) {
            $sumPct = $paymentDistribution['zinipay']['percentage'] + $paymentDistribution['cod']['percentage'];
            if ($sumPct > 0 && $sumPct !== 100) {
                if ($paymentDistribution['zinipay']['count'] >= $paymentDistribution['cod']['count']) {
                    $paymentDistribution['zinipay']['percentage'] += (100 - $sumPct);
                } else {
                    $paymentDistribution['cod']['percentage'] += (100 - $sumPct);
                }
            }
        }

        // 3. Top 5 Most Selling Categories Dynamically from DB (Real-time Order Items Aggregation)
        $catSql = "SELECT 
            c.id, 
            c.name, 
            c.slug,
            COUNT(DISTINCT p.id) as product_count,
            CAST(
                COALESCE(cat_sales.total_qty, 0) + 
                CASE WHEN COALESCE(cat_sales.total_qty, 0) = 0 THEN COALESCE(SUM(p.sales_count), 0) ELSE 0 END
                AS UNSIGNED
            ) as total_units_sold,
            CAST(
                COALESCE(cat_sales.total_revenue, 0) + 
                CASE WHEN COALESCE(cat_sales.total_revenue, 0) = 0 THEN COALESCE(SUM(p.sales_count * COALESCE(p.sale_price, p.price)), 0) ELSE 0 END
                AS DECIMAL(12,2)
            ) as total_revenue,
            COALESCE(cat_sales.order_count, 0) as total_orders
        FROM categories c
        LEFT JOIN categories sub ON sub.parent_id = c.id
        LEFT JOIN products p ON (p.category_id = c.id OR p.category_id = sub.id) AND p.status != 'archived'
        LEFT JOIN (
            SELECT 
                COALESCE(c_sub.parent_id, p2.category_id) as effective_cat_id,
                SUM(oi.quantity) as total_qty,
                SUM(oi.subtotal) as total_revenue,
                COUNT(DISTINCT oi.order_id) as order_count
            FROM order_items oi
            JOIN orders o2 ON oi.order_id = o2.id
            JOIN products p2 ON oi.product_id = p2.id
            LEFT JOIN categories c_sub ON p2.category_id = c_sub.id
            WHERE o2.order_status != 'cancelled' {$orderItemDateCondition}
            GROUP BY effective_cat_id
        ) cat_sales ON (c.id = cat_sales.effective_cat_id)
        WHERE c.status = 'active' OR c.status IS NULL
        GROUP BY c.id, c.name, c.slug, cat_sales.total_qty, cat_sales.total_revenue, cat_sales.order_count
        ORDER BY total_units_sold DESC, total_revenue DESC, product_count DESC, c.name ASC
        LIMIT 5";

        $catStmt = $db->prepare($catSql);
        $catStmt->execute($params);
        $topCategories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

        // 4. Order Status Distribution
        $statusSql = "SELECT o.`order_status`, COUNT(*) as cnt, COALESCE(SUM(o.total_amount), 0) as total_amount
                      FROM `orders` o
                      WHERE 1=1 {$dateCondition}
                      GROUP BY o.`order_status`";
        $statusStmt = $db->prepare($statusSql);
        $statusStmt->execute($params);
        $orderStatusRows = $statusStmt->fetchAll(PDO::FETCH_ASSOC);

        $orderStatuses = [
            'pending' => 0, 'processing' => 0, 'shipped' => 0, 'delivered' => 0, 'cancelled' => 0
        ];
        foreach ($orderStatusRows as $sr) {
            $st = strtolower($sr['order_status']);
            $orderStatuses[$st] = (int) $sr['cnt'];
        }

        // 5. Daily Sales Trend for Chart.js
        $trendSql = "SELECT DATE(o.created_at) as sale_date,
                            COUNT(*) as orders_count,
                            COALESCE(SUM(o.total_amount), 0) as day_revenue
                     FROM `orders` o
                     WHERE o.order_status != 'cancelled' {$dateCondition}
                     GROUP BY DATE(o.created_at)
                     ORDER BY sale_date ASC
                     LIMIT 30";
        $trendStmt = $db->prepare($trendSql);
        $trendStmt->execute($params);
        $trendRows = $trendStmt->fetchAll(PDO::FETCH_ASSOC);

        // 6. Top 5 Selling Products from DB
        $prodSql = "SELECT p.id, p.name, p.slug, p.sku, p.price, p.sale_price, p.thumbnail, p.stock,
                           c.name as category_name,
                           COALESCE(oi_agg.total_qty, 0) + COALESCE(p.sales_count, 0) as total_sold,
                           COALESCE(oi_agg.total_subtotal, 0) + (COALESCE(p.sales_count, 0) * COALESCE(p.sale_price, p.price)) as total_sales
                    FROM products p
                    LEFT JOIN categories c ON p.category_id = c.id
                    LEFT JOIN (
                        SELECT oi.product_id, SUM(oi.quantity) as total_qty, SUM(oi.subtotal) as total_subtotal
                        FROM order_items oi
                        JOIN orders o ON oi.order_id = o.id
                        WHERE o.order_status != 'cancelled'
                        GROUP BY oi.product_id
                    ) oi_agg ON p.id = oi_agg.product_id
                    WHERE p.status != 'archived'
                    ORDER BY total_sold DESC, total_sales DESC
                    LIMIT 5";
        $topProducts = $db->query($prodSql)->fetchAll(PDO::FETCH_ASSOC);

        // 7. Delivery Zones breakdown dynamically from DB
        $zoneSql = "SELECT 
            CASE 
                WHEN LOWER(TRIM(shipping_district)) LIKE '%dhaka%' THEN 'Inside Dhaka Metro'
                WHEN LOWER(TRIM(shipping_district)) LIKE '%gazipur%' THEN 'Gazipur District'
                ELSE 'Outside Dhaka / Nationwide'
            END as zone_name,
            COUNT(*) as order_count,
            COALESCE(SUM(total_amount), 0) as total_revenue
        FROM orders o
        WHERE o.order_status != 'cancelled' {$dateCondition}
        GROUP BY zone_name
        ORDER BY total_revenue DESC";
        $zoneStmt = $db->prepare($zoneSql);
        $zoneStmt->execute($params);
        $zoneRows = $zoneStmt->fetchAll(PDO::FETCH_ASSOC);

        $deliveryZones = [];
        $totalZoneRev = 0;
        foreach ($zoneRows as $zr) {
            $totalZoneRev += (float) $zr['total_revenue'];
        }
        foreach ($zoneRows as $zr) {
            $rev = (float) $zr['total_revenue'];
            $pct = $totalZoneRev > 0 ? round(($rev / $totalZoneRev) * 100, 1) : 0;
            $deliveryZones[] = [
                'zone_name' => $zr['zone_name'],
                'order_count' => (int) $zr['order_count'],
                'total_revenue' => $rev,
                'percentage' => $pct,
            ];
        }

        // 8. Recent High-Value Orders
        $recentOrdersSql = "SELECT id, order_number, customer_name, customer_email, total_amount, payment_method, payment_status, order_status, created_at
                            FROM orders
                            ORDER BY created_at DESC
                            LIMIT 5";
        $recentOrders = $db->query($recentOrdersSql)->fetchAll(PDO::FETCH_ASSOC);

        return [
            'total_revenue' => (float) $overall['total_revenue'],
            'total_orders' => (int) $overall['total_orders'],
            'avg_order_value' => (float) $overall['avg_order_value'],
            'average_order_value' => (float) $overall['avg_order_value'],
            'total_units_sold' => $totalUnitsSold,
            'total_customers' => (int) $overall['total_customers'],
            'gross_subtotal' => (float) $overall['gross_subtotal'],
            'total_discount' => (float) $overall['total_discount'],
            'total_shipping' => (float) $overall['total_shipping'],
            'payment_distribution' => $paymentDistribution,
            'delivery_zones' => $deliveryZones,
            'order_statuses' => $orderStatuses,
            'top_categories' => $topCategories,
            'top_products' => $topProducts,
            'sales_trend' => $trendRows,
            'recent_orders' => $recentOrders,
            'filters' => [
                'period' => $period,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ];
    }

    /**
     * Export any report type as an RFC-4180 compliant CSV string with UTF-8 BOM.
     */
    public function exportCsv(string $type, array $filters = []): array
    {
        $type = strtolower(trim($type));
        $filename = "{$type}_report_" . date('Y-m-d_His') . ".csv";

        $output = fopen('php://temp', 'r+');
        // Prepend UTF-8 BOM for flawless Excel rendering
        fwrite($output, "\xEF\xBB\xBF");

        switch ($type) {
            case 'revenue':
                $data = $this->getRevenueReport($filters);
                fputcsv($output, ['Period Date', 'Orders Count', 'Gross Revenue (BDT)', 'Discounts (BDT)', 'Shipping Fees (BDT)', 'Net Revenue (BDT)']);
                foreach ($data['rows'] as $r) {
                    fputcsv($output, [
                        $r['period'],
                        $r['orders_count'],
                        number_format($r['gross_revenue'], 2, '.', ''),
                        number_format($r['discount_sum'], 2, '.', ''),
                        number_format($r['shipping_sum'], 2, '.', ''),
                        number_format($r['net_revenue'], 2, '.', ''),
                    ]);
                }
                // Totals row
                fputcsv($output, ['TOTAL', $data['totals']['total_orders'], number_format($data['totals']['total_gross'], 2, '.', ''), number_format($data['totals']['total_discounts'], 2, '.', ''), number_format($data['totals']['total_shipping'], 2, '.', ''), number_format($data['totals']['total_net'], 2, '.', '')]);
                break;

            case 'sales':
                $data = $this->getSalesReport($filters);
                fputcsv($output, ['Product ID', 'Product Name', 'SKU', 'Category', 'Units Sold', 'Average Price (BDT)', 'Total Sales (BDT)']);
                foreach ($data['rows'] as $r) {
                    fputcsv($output, [
                        $r['product_id'],
                        $r['product_name'],
                        $r['sku'],
                        $r['category_name'] ?? 'N/A',
                        $r['units_sold'],
                        number_format($r['avg_price'], 2, '.', ''),
                        number_format($r['total_sales'], 2, '.', ''),
                    ]);
                }
                fputcsv($output, ['TOTAL', '', '', '', $data['totals']['total_units'], '', number_format($data['totals']['total_sales'], 2, '.', '')]);
                break;

            case 'orders':
                $data = $this->getOrderReport($filters);
                fputcsv($output, ['Order Number', 'Customer Name', 'Email', 'Phone', 'District', 'Items', 'Subtotal (BDT)', 'Discount (BDT)', 'Shipping (BDT)', 'Total (BDT)', 'Payment Method', 'Payment Status', 'Order Status', 'Placed Date']);
                foreach ($data['rows'] as $r) {
                    fputcsv($output, [
                        $r['order_number'],
                        $r['customer_name'],
                        $r['customer_email'],
                        $r['customer_phone'],
                        $r['shipping_district'],
                        $r['items_count'],
                        number_format($r['subtotal'], 2, '.', ''),
                        number_format($r['discount_amount'], 2, '.', ''),
                        number_format($r['shipping_cost'], 2, '.', ''),
                        number_format($r['total_amount'], 2, '.', ''),
                        strtoupper($r['payment_method']),
                        ucfirst($r['payment_status']),
                        ucfirst($r['order_status']),
                        $r['created_at'],
                    ]);
                }
                fputcsv($output, ['TOTAL', '', '', '', '', $data['totals']['total_orders'] . ' Orders', '', '', '', number_format($data['totals']['total_amount'], 2, '.', ''), '', '', '', '']);
                break;

            case 'products':
                $data = $this->getProductReport($filters);
                fputcsv($output, ['Product Name', 'SKU', 'Category', 'Price (BDT)', 'Stock', 'Status', 'Views', 'Reviews', 'Rating', 'Units Sold', 'Generated Revenue (BDT)']);
                foreach ($data['rows'] as $r) {
                    fputcsv($output, [
                        $r['name'],
                        $r['sku'],
                        $r['category_name'] ?? 'N/A',
                        number_format($r['sale_price'] ?? $r['price'], 2, '.', ''),
                        $r['stock'],
                        ucfirst($r['status']),
                        $r['views_count'],
                        $r['reviews_count'],
                        $r['rating'],
                        $r['sales_count'],
                        number_format($r['revenue'], 2, '.', ''),
                    ]);
                }
                fputcsv($output, ['TOTAL', '', '', '', '', '', $data['totals']['total_views'], $data['totals']['total_reviews'], '', $data['totals']['total_sales'], number_format($data['totals']['total_revenue'], 2, '.', '')]);
                break;

            case 'customers':
                $data = $this->getCustomerReport($filters);
                fputcsv($output, ['Customer ID', 'Name', 'Email', 'Phone', 'Status', 'Registered Date', 'Orders Count', 'Total Spent (BDT)', 'Average Order Value (BDT)', 'Last Order Date']);
                foreach ($data['rows'] as $r) {
                    fputcsv($output, [
                        $r['id'],
                        $r['name'],
                        $r['email'],
                        $r['phone'] ?? 'N/A',
                        ucfirst($r['status']),
                        $r['registered_at'],
                        $r['orders_count'],
                        number_format($r['total_spent'], 2, '.', ''),
                        number_format($r['aov'], 2, '.', ''),
                        $r['last_order_date'] ?? 'Never',
                    ]);
                }
                fputcsv($output, ['TOTAL', '', '', '', '', '', '', number_format($data['totals']['total_spent_all'], 2, '.', ''), number_format($data['totals']['overall_aov'], 2, '.', ''), '']);
                break;

            case 'inventory':
            default:
                $data = $this->getInventoryReport($filters);
                fputcsv($output, ['Product ID', 'Product Name', 'SKU', 'Category', 'Current Stock', 'Threshold', 'Condition', 'Unit Price (BDT)', 'Inventory Valuation (BDT)']);
                foreach ($data['rows'] as $r) {
                    fputcsv($output, [
                        $r['id'],
                        $r['name'],
                        $r['sku'],
                        $r['category_name'] ?? 'N/A',
                        $r['stock'],
                        $r['low_stock_threshold'],
                        str_replace('_', ' ', strtoupper($r['condition'])),
                        number_format($r['unit_price'], 2, '.', ''),
                        number_format($r['valuation'], 2, '.', ''),
                    ]);
                }
                fputcsv($output, ['TOTAL', '', '', '', $data['totals']['total_units'], '', '', '', number_format($data['totals']['total_valuation'], 2, '.', '')]);
                break;
        }

        rewind($output);
        $csvContent = stream_get_contents($output);
        fclose($output);

        return [
            'filename' => $filename,
            'content' => $csvContent,
        ];
    }
}
