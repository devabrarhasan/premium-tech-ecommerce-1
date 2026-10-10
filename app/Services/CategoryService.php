<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Category;
use App\Repositories\CategoryRepository;
use App\Validators\Validator;

class CategoryService extends BaseService
{
    private CategoryRepository $categoryRepository;

    public function __construct(?CategoryRepository $categoryRepository = null)
    {
        $this->categoryRepository = $categoryRepository ?? new CategoryRepository();
    }

    public function list(array $filters = []): array
    {
        return $this->categoryRepository->getAllWithParents($filters);
    }

    public function getParents(?int $excludeId = null): array
    {
        return $this->categoryRepository->getParents($excludeId);
    }

    public function get(int $id): ?Category
    {
        return $this->categoryRepository->find($id);
    }

    public function create(array $data, ?int $adminId = null): array
    {
        $validator = Validator::make($data, [
            'name' => 'required|min:2|max:100',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $name = trim((string) $data['name']);
        $rawSlug = !empty($data['slug']) ? trim((string) $data['slug']) : $name;
        $slug = $this->generateUniqueSlug($rawSlug);

        $payload = [
            'parent_id' => null,
            'name' => $name,
            'slug' => $slug,
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'image' => $this->normalizeImageUrl($data['image'] ?? null),
            'banner' => !empty($data['banner']) ? trim((string) $data['banner']) : null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'status' => ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
            'meta_title' => !empty($data['meta_title']) ? trim((string) $data['meta_title']) : null,
            'meta_description' => !empty($data['meta_description']) ? trim((string) $data['meta_description']) : null,
        ];

        $categoryId = (int) $this->categoryRepository->create($payload);
        $category = $this->categoryRepository->find($categoryId);

        $this->logAdminAction($adminId, 'create', $categoryId, "Created category '{$name}'");

        return $this->success($category, 'Category created successfully.', 201);
    }

    public function update(int $id, array $data, ?int $adminId = null): array
    {
        $category = $this->categoryRepository->find($id);
        if (!$category) {
            return $this->error('Category not found.', 404);
        }

        $validator = Validator::make($data, [
            'name' => 'required|min:2|max:100',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $name = trim((string) $data['name']);
        $rawSlug = !empty($data['slug']) ? trim((string) $data['slug']) : $name;
        $slug = $this->generateUniqueSlug($rawSlug, $id);

        $payload = [
            'parent_id' => null,
            'name' => $name,
            'slug' => $slug,
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'image' => $this->normalizeImageUrl($data['image'] ?? null),
            'banner' => !empty($data['banner']) ? trim((string) $data['banner']) : null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'status' => ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
            'meta_title' => !empty($data['meta_title']) ? trim((string) $data['meta_title']) : null,
            'meta_description' => !empty($data['meta_description']) ? trim((string) $data['meta_description']) : null,
        ];

        $this->categoryRepository->update($id, $payload);
        $updatedCategory = $this->categoryRepository->find($id);

        $this->logAdminAction($adminId, 'update', $id, "Updated category '{$name}'");

        return $this->success($updatedCategory, 'Category updated successfully.');
    }

    public function delete(int $id, ?int $adminId = null): array
    {
        $category = $this->categoryRepository->find($id);
        if (!$category) {
            return $this->error('Category not found.', 404);
        }

        // Prevent accidental data loss (PRD Page 41: "Prevent accidental data loss")
        $productCount = $this->categoryRepository->countProducts($id);
        if ($productCount > 0) {
            return $this->error("Cannot delete category '{$category->name}'. It has {$productCount} product(s) attached.", 422);
        }

        $this->categoryRepository->delete($id);

        $this->logAdminAction($adminId, 'delete', $id, "Deleted category '{$category->name}'");

        return $this->success(null, 'Category deleted successfully.');
    }

    public function toggleStatus(int $id, ?int $adminId = null): array
    {
        $category = $this->categoryRepository->find($id);
        if (!$category) {
            return $this->error('Category not found.', 404);
        }

        $this->categoryRepository->toggleStatus($id);
        $updated = $this->categoryRepository->find($id);

        $this->logAdminAction($adminId, 'toggle_status', $id, "Changed category '{$category->name}' status to {$updated->status}");

        return $this->success($updated, "Category status updated to {$updated->status}.");
    }

    private function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $baseSlug = str_slug($title);
        if ($baseSlug === '') {
            $baseSlug = 'category';
        }

        $slug = $baseSlug;
        $counter = 1;

        while ($this->categoryRepository->slugExists($slug, $excludeId)) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function logAdminAction(?int $adminId, string $action, int $targetId, string $description): void
    {
        if ($adminId === null) {
            $adminId = \App\Core\Session::get('admin_id');
        }

        if (!$adminId) {
            return;
        }

        try {
            $db = Database::getConnection();
            $db->prepare("INSERT INTO `admin_logs` (`admin_id`, `action`, `target_type`, `target_id`, `description`, `ip_address`)
                VALUES (:aid, :action, 'category', :tid, :desc, :ip)")
                ->execute([
                    'aid' => $adminId,
                    'action' => $action,
                    'tid' => $targetId,
                    'desc' => $description,
                    'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                ]);
        } catch (\Throwable $e) {
            // Non-critical logging failure
        }
    }

    /**
     * Clean and normalize category icon image URL.
     * Automatically converts Flaticon webpage URLs to direct CDN image URLs.
     */
    private function normalizeImageUrl(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        $url = trim($url);
        if ($url === '') {
            return null;
        }

        // Flaticon webpage URL auto-converter
        // e.g. https://www.flaticon.com/free-icon/air-conditioner_1530297?term=ac...
        // e.g. https://www.flaticon.com/premium-icon/laptop_1234567
        if (preg_match('/flaticon\.com\/(?:[a-z-]+\/)?(?:free-icon|premium-icon)\/[a-zA-Z0-9_-]+_(\d+)/i', $url, $matches)) {
            $iconId = $matches[1];
            $folder = (int) floor(((int) $iconId) / 1000);
            return "https://cdn-icons-png.flaticon.com/512/{$folder}/{$iconId}.png";
        }

        return $url;
    }
}

