<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\Core\Database;
use PDO;

/**
 * Admin Dashboard Service
 * Phase 14 — Step 42 (PRD Sections 05, 77, 78, 79, 80, 81 & Worklog Step 42)
 * 
 * Aggregates core platform metrics, revenue charts, order summary distribution,
 * top-selling hardware, low-stock alerts, and commercial package cap monitoring.
 */
class DashboardService
{
    private ?PDO $db;
    public const COMMERCIAL_PRODUCT_LIMIT = 50;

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
     * Get core summary metrics for the 5 dashboard KPI cards.
     */
    public function getStats(): array
    {
        $db = $this->getDb();

        // 1. Gross Confirmed Revenue (lifetime & current month)
        $totalRevenueStmt = $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM `orders` WHERE `order_status` != 'cancelled'");
        $totalRevenue = (float) $totalRevenueStmt->fetchColumn();

        $thisMonthStmt = $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM `orders` WHERE `order_status` != 'cancelled' AND `created_at` >= DATE_FORMAT(CURRENT_DATE, '%Y-%m-01')");
        $thisMonthRevenue = (float) $thisMonthStmt->fetchColumn();

        $lastMonthStmt = $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM `orders` WHERE `order_status` != 'cancelled' AND `created_at` >= DATE_FORMAT(CURRENT_DATE - INTERVAL 1 MONTH, '%Y-%m-01') AND `created_at` < DATE_FORMAT(CURRENT_DATE, '%Y-%m-01')");
        $lastMonthRevenue = (float) $lastMonthStmt->fetchColumn();

        $revenueGrowth = 0.0;
        if ($lastMonthRevenue > 0) {
            $revenueGrowth = round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1);
        }

        // 2. Orders Statistics
        $ordersStmt = $db->query("SELECT COUNT(*) FROM `orders`");
        $totalOrders = (int) $ordersStmt->fetchColumn();

        $todayOrdersStmt = $db->query("SELECT COUNT(*) FROM `orders` WHERE DATE(`created_at`) = CURRENT_DATE");
        $todayOrders = (int) $todayOrdersStmt->fetchColumn();

        $pendingOrdersStmt = $db->query("SELECT COUNT(*) FROM `orders` WHERE `order_status` IN ('pending', 'confirmed')");
        $pendingOrders = (int) $pendingOrdersStmt->fetchColumn();

        $deliveredOrdersStmt = $db->query("SELECT COUNT(*) FROM `orders` WHERE `order_status` = 'delivered'");
        $deliveredOrders = (int) $deliveredOrdersStmt->fetchColumn();

        // 3. Customers Statistics
        $customersStmt = $db->query("SELECT COUNT(*) FROM `users` WHERE `status` = 'active'");
        $totalCustomers = (int) $customersStmt->fetchColumn();

        $newCustomersStmt = $db->query("SELECT COUNT(*) FROM `users` WHERE `created_at` >= DATE_FORMAT(CURRENT_DATE, '%Y-%m-01')");
        $newCustomersThisMonth = (int) $newCustomersStmt->fetchColumn();

        // 4. Products & Commercial 50-Product Limit Tracker (PRD Section 05 & 77)
        $productsStmt = $db->query("SELECT COUNT(*) FROM `products` WHERE `status` = 'published'");
        $activeProducts = (int) $productsStmt->fetchColumn();

        $maxProducts = self::COMMERCIAL_PRODUCT_LIMIT;
        $usagePercent = min(100, (int) round(($activeProducts / $maxProducts) * 100));
        $isNearLimit = ($activeProducts >= 45 && $activeProducts < $maxProducts);
        $isLimitReached = ($activeProducts >= $maxProducts);

        // 5. Low Stock Alert Count (stock <= low_stock_threshold)
        $lowStockStmt = $db->query("SELECT COUNT(*) FROM `products` WHERE `stock` <= `low_stock_threshold` AND `status` != 'archived'");
        $lowStockCount = (int) $lowStockStmt->fetchColumn();

        return [
            'total_revenue' => $totalRevenue,
            'this_month_revenue' => $thisMonthRevenue,
            'last_month_revenue' => $lastMonthRevenue,
            'revenue_growth' => $revenueGrowth,
            'total_orders' => $totalOrders,
            'today_orders' => $todayOrders,
            'pending_orders' => $pendingOrders,
            'delivered_orders' => $deliveredOrders,
            'total_customers' => $totalCustomers,
            'new_customers_this_month' => $newCustomersThisMonth,
            'active_products' => $activeProducts,
            'max_products' => $maxProducts,
            'products_usage_percent' => $usagePercent,
            'is_near_limit' => $isNearLimit,
            'is_limit_reached' => $isLimitReached,
            'low_stock_count' => $lowStockCount,
        ];
    }

    /**
     * Get aggregated revenue chart data for interactive chart controls (PRD Section 78).
     * Supported periods: '7d', '30d', '3m', '12m'.
     */
    public function getRevenueChartData(string $period = '30d'): array
    {
        $db = $this->getDb();
        $period = strtolower(trim($period));

        $labels = [];
        $values = [];
        $ordersCount = [];

        switch ($period) {
            case '7d':
                // 7 daily intervals
                $days = 7;
                $startDate = date('Y-m-d', strtotime("-6 days"));
                
                $stmt = $db->prepare("SELECT DATE(`created_at`) as dt, COALESCE(SUM(total_amount), 0) as rev, COUNT(*) as cnt 
                    FROM `orders` 
                    WHERE `order_status` != 'cancelled' AND DATE(`created_at`) >= :start 
                    GROUP BY DATE(`created_at`)");
                $stmt->execute(['start' => $startDate]);
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $indexed = [];
                foreach ($rows as $r) {
                    $indexed[$r['dt']] = ['rev' => (float) $r['rev'], 'cnt' => (int) $r['cnt']];
                }

                for ($i = 6; $i >= 0; $i--) {
                    $d = date('Y-m-d', strtotime("-{$i} days"));
                    $labels[] = date('D, M j', strtotime($d));
                    $values[] = $indexed[$d]['rev'] ?? 0.0;
                    $ordersCount[] = $indexed[$d]['cnt'] ?? 0;
                }
                break;

            case '3m':
                // 12 weekly intervals
                $stmt = $db->query("SELECT YEARWEEK(`created_at`, 1) as yw, MIN(DATE(`created_at`)) as start_dt, COALESCE(SUM(total_amount), 0) as rev, COUNT(*) as cnt 
                    FROM `orders` 
                    WHERE `order_status` != 'cancelled' AND `created_at` >= CURRENT_DATE - INTERVAL 3 MONTH 
                    GROUP BY YEARWEEK(`created_at`, 1) 
                    ORDER BY yw ASC");
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (!empty($rows)) {
                    foreach ($rows as $r) {
                        $labels[] = 'Wk ' . date('M j', strtotime($r['start_dt']));
                        $values[] = (float) $r['rev'];
                        $ordersCount[] = (int) $r['cnt'];
                    }
                } else {
                    // Fallback empty weeks
                    for ($w = 11; $w >= 0; $w--) {
                        $labels[] = 'Wk -' . $w;
                        $values[] = 0.0;
                        $ordersCount[] = 0;
                    }
                }
                break;

            case '12m':
                // 12 monthly intervals
                $stmt = $db->query("SELECT DATE_FORMAT(`created_at`, '%Y-%m') as ym, COALESCE(SUM(total_amount), 0) as rev, COUNT(*) as cnt 
                    FROM `orders` 
                    WHERE `order_status` != 'cancelled' AND `created_at` >= CURRENT_DATE - INTERVAL 12 MONTH 
                    GROUP BY DATE_FORMAT(`created_at`, '%Y-%m') 
                    ORDER BY ym ASC");
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $indexed = [];
                foreach ($rows as $r) {
                    $indexed[$r['ym']] = ['rev' => (float) $r['rev'], 'cnt' => (int) $r['cnt']];
                }

                for ($m = 11; $m >= 0; $m--) {
                    $ym = date('Y-m', strtotime("-{$m} months"));
                    $labels[] = date('M Y', strtotime("-{$m} months"));
                    $values[] = $indexed[$ym]['rev'] ?? 0.0;
                    $ordersCount[] = $indexed[$ym]['cnt'] ?? 0;
                }
                break;

            case '30d':
            default:
                // Default 30 daily intervals
                $period = '30d';
                $days = 30;
                $startDate = date('Y-m-d', strtotime("-29 days"));

                $stmt = $db->prepare("SELECT DATE(`created_at`) as dt, COALESCE(SUM(total_amount), 0) as rev, COUNT(*) as cnt 
                    FROM `orders` 
                    WHERE `order_status` != 'cancelled' AND DATE(`created_at`) >= :start 
                    GROUP BY DATE(`created_at`)");
                $stmt->execute(['start' => $startDate]);
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $indexed = [];
                foreach ($rows as $r) {
                    $indexed[$r['dt']] = ['rev' => (float) $r['rev'], 'cnt' => (int) $r['cnt']];
                }

                for ($i = 29; $i >= 0; $i--) {
                    $d = date('Y-m-d', strtotime("-{$i} days"));
                    $labels[] = date('M j', strtotime($d));
                    $values[] = $indexed[$d]['rev'] ?? 0.0;
                    $ordersCount[] = $indexed[$d]['cnt'] ?? 0;
                }
                break;
        }

        $totalPeriodRevenue = array_sum($values);
        $totalPeriodOrders = array_sum($ordersCount);

        return [
            'period' => $period,
            'labels' => $labels,
            'values' => $values,
            'orders' => $ordersCount,
            'total_revenue' => $totalPeriodRevenue,
            'total_orders' => $totalPeriodOrders,
        ];
    }

    /**
     * Get Order Summary status breakdown (PRD Section 79).
     * Grouping: Confirmed, Processing, Shipped, Delivered, Cancelled.
     */
    public function getOrderSummary(): array
    {
        $db = $this->getDb();

        $stmt = $db->query("SELECT `order_status`, COUNT(*) as cnt, COALESCE(SUM(total_amount), 0) as amt 
            FROM `orders` 
            GROUP BY `order_status`");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $statuses = [
            'confirmed' => ['label' => 'Confirmed', 'count' => 0, 'amount' => 0.0, 'color' => '#F59E0B'],
            'processing' => ['label' => 'Processing', 'count' => 0, 'amount' => 0.0, 'color' => '#2563EB'],
            'shipped' => ['label' => 'Shipped', 'count' => 0, 'amount' => 0.0, 'color' => '#8B5CF6'],
            'delivered' => ['label' => 'Delivered', 'count' => 0, 'amount' => 0.0, 'color' => '#10B981'],
            'cancelled' => ['label' => 'Cancelled', 'count' => 0, 'amount' => 0.0, 'color' => '#EF4444'],
        ];

        $totalCount = 0;
        foreach ($rows as $r) {
            $status = strtolower(trim((string)($r['order_status'] ?? '')));
            $count = (int) $r['cnt'];
            $amount = (float) $r['amt'];
            $totalCount += $count;

            if ($status === 'confirmed' || $status === 'pending') {
                $statuses['confirmed']['count'] += $count;
                $statuses['confirmed']['amount'] += $amount;
            } elseif ($status === 'processing' || $status === 'packed') {
                $statuses['processing']['count'] += $count;
                $statuses['processing']['amount'] += $amount;
            } elseif ($status === 'shipped') {
                $statuses['shipped']['count'] += $count;
                $statuses['shipped']['amount'] += $amount;
            } elseif ($status === 'delivered') {
                $statuses['delivered']['count'] += $count;
                $statuses['delivered']['amount'] += $amount;
            } elseif (in_array($status, ['cancelled', 'failed', 'returned', 'refunded'], true)) {
                $statuses['cancelled']['count'] += $count;
                $statuses['cancelled']['amount'] += $amount;
            } else {
                $statuses['confirmed']['count'] += $count;
                $statuses['confirmed']['amount'] += $amount;
            }
        }

        // Calculate percentages
        foreach ($statuses as $k => $item) {
            $statuses[$k]['percentage'] = $totalCount > 0 ? (int) round(($item['count'] / $totalCount) * 100) : 0;
        }

        return [
            'statuses' => $statuses,
            'total_orders' => $totalCount,
        ];
    }

    /**
     * Get Top-Selling Hardware Products (PRD Section 80).
     * Computes real-time dynamic sales and revenue from actual confirmed order items.
     * Returns an empty array if no real product sales exist yet.
     */
    public function getTopProducts(int $limit = 5): array
    {
        $db = $this->getDb();

        $sql = "SELECT p.id, p.name, p.slug, p.sku, p.thumbnail, p.price, p.sale_price, p.stock, 
                       c.name as category_name,
                       sales.units_sold,
                       sales.revenue
                FROM `products` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                INNER JOIN (
                    SELECT oi.product_id,
                           SUM(oi.quantity) as units_sold,
                           SUM(oi.subtotal) as revenue
                    FROM `order_items` oi
                    JOIN `orders` o ON oi.order_id = o.id
                    WHERE o.order_status NOT IN ('cancelled', 'failed')
                    GROUP BY oi.product_id
                ) sales ON p.id = sales.product_id
                WHERE p.status = 'published' AND sales.units_sold > 0
                ORDER BY sales.units_sold DESC, sales.revenue DESC, p.id ASC
                LIMIT :limit";

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get Low Stock Inventory Alert Products (PRD Section 81).
     */
    public function getLowStockProducts(int $limit = 5): array
    {
        $db = $this->getDb();

        $sql = "SELECT p.id, p.name, p.slug, p.sku, p.thumbnail, p.stock, p.low_stock_threshold, p.price,
                       c.name as category_name
                FROM `products` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                WHERE p.stock <= p.low_stock_threshold AND p.status != 'archived'
                ORDER BY p.stock ASC, p.id ASC
                LIMIT :limit";

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get Recent Store Orders.
     */
    public function getRecentOrders(int $limit = 5): array
    {
        $db = $this->getDb();

        $sql = "SELECT o.id, o.order_number, o.total_amount, o.order_status, o.payment_status, o.created_at,
                       COALESCE(u.name, o.customer_name, 'Guest Customer') as customer_name,
                       COALESCE(u.email, o.customer_email) as customer_email,
                       (SELECT COUNT(*) FROM `order_items` WHERE `order_id` = o.id) as items_count
                FROM `orders` o
                LEFT JOIN `users` u ON o.user_id = u.id
                ORDER BY o.id DESC
                LIMIT :limit";

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get Recent Administrative Activity Logs.
     */
    public function getRecentAuditLogs(int $limit = 5): array
    {
        $db = $this->getDb();

        try {
            $stmt = $db->prepare("SELECT `action`, `description`, `created_at` FROM `admin_logs` ORDER BY `id` DESC LIMIT :limit");
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            return [];
        }
    }
}
