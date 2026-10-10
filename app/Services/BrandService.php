<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Brand;
use App\Repositories\BrandRepository;
use App\Validators\Validator;

class BrandService extends BaseService
{
    private BrandRepository $brandRepository;

    public function __construct(?BrandRepository $brandRepository = null)
    {
        $this->brandRepository = $brandRepository ?? new BrandRepository();
    }

    public function list(array $filters = []): array
    {
        return $this->brandRepository->getAllWithProductCounts($filters);
    }

    public function get(int $id): ?Brand
    {
        return $this->brandRepository->find($id);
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
            'name' => $name,
            'slug' => $slug,
            'logo' => !empty($data['logo']) ? trim((string) $data['logo']) : null,
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'website' => !empty($data['website']) ? trim((string) $data['website']) : null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'status' => ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
            'meta_title' => !empty($data['meta_title']) ? trim((string) $data['meta_title']) : null,
            'meta_description' => !empty($data['meta_description']) ? trim((string) $data['meta_description']) : null,
        ];

        $brandId = (int) $this->brandRepository->create($payload);
        $brand = $this->brandRepository->find($brandId);

        $this->logAdminAction($adminId, 'create', $brandId, "Created brand '{$name}'");

        return $this->success($brand, 'Brand created successfully.', 201);
    }

    public function update(int $id, array $data, ?int $adminId = null): array
    {
        $brand = $this->brandRepository->find($id);
        if (!$brand) {
            return $this->error('Brand not found.', 404);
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
            'name' => $name,
            'slug' => $slug,
            'logo' => !empty($data['logo']) ? trim((string) $data['logo']) : null,
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'website' => !empty($data['website']) ? trim((string) $data['website']) : null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'status' => ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
            'meta_title' => !empty($data['meta_title']) ? trim((string) $data['meta_title']) : null,
            'meta_description' => !empty($data['meta_description']) ? trim((string) $data['meta_description']) : null,
        ];

        $this->brandRepository->update($id, $payload);
        $updated = $this->brandRepository->find($id);

        $this->logAdminAction($adminId, 'update', $id, "Updated brand '{$name}'");

        return $this->success($updated, 'Brand updated successfully.');
    }

    public function delete(int $id, ?int $adminId = null): array
    {
        $brand = $this->brandRepository->find($id);
        if (!$brand) {
            return $this->error('Brand not found.', 404);
        }

        // Product safety check (PRD Page 41: "Prevent accidental data loss")
        $productCount = $this->brandRepository->countProducts($id);
        if ($productCount > 0) {
            return $this->error("Cannot delete brand '{$brand->name}'. It has {$productCount} product(s) attached.", 422);
        }

        $this->brandRepository->delete($id);

        $this->logAdminAction($adminId, 'delete', $id, "Deleted brand '{$brand->name}'");

        return $this->success(null, 'Brand deleted successfully.');
    }

    public function toggleStatus(int $id, ?int $adminId = null): array
    {
        $brand = $this->brandRepository->find($id);
        if (!$brand) {
            return $this->error('Brand not found.', 404);
        }

        $this->brandRepository->toggleStatus($id);
        $updated = $this->brandRepository->find($id);

        $this->logAdminAction($adminId, 'toggle_status', $id, "Changed brand '{$brand->name}' status to {$updated->status}");

        return $this->success($updated, "Brand status updated to {$updated->status}.");
    }

    private function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $baseSlug = str_slug($title);
        if ($baseSlug === '') {
            $baseSlug = 'brand';
        }

        $slug = $baseSlug;
        $counter = 1;

        while ($this->brandRepository->slugExists($slug, $excludeId)) {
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
                VALUES (:aid, :action, 'brand', :tid, :desc, :ip)")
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
     * Get list of distinct brands that currently have products in the catalog.
     *
     * @return array<\App\Models\Brand>
     */
    public function getBrandsWithProducts(): array
    {
        return $this->brandRepository->getBrandsWithProducts();
    }
}

