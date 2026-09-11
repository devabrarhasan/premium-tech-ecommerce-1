<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\SpecificationField;
use App\Models\SpecificationGroup;
use App\Repositories\CategoryRepository;
use App\Repositories\SpecificationRepository;
use App\Validators\Validator;

class SpecificationService extends BaseService
{
    private SpecificationRepository $specRepo;
    private CategoryRepository $catRepo;

    public function __construct(
        ?SpecificationRepository $specRepo = null,
        ?CategoryRepository $catRepo = null
    ) {
        $this->specRepo = $specRepo ?? new SpecificationRepository();
        $this->catRepo = $catRepo ?? new CategoryRepository();
    }

    // ----------------------------------------------------
    // Specification Groups
    // ----------------------------------------------------

    public function listGroups(?int $categoryId = null): array
    {
        return $this->specRepo->getAllGroups($categoryId);
    }

    public function getGroup(int $id): ?SpecificationGroup
    {
        return $this->specRepo->findGroup($id);
    }

    public function createGroup(array $data, ?int $adminId = null): array
    {
        $validator = Validator::make($data, [
            'name' => 'required|min:2|max:100',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $name = trim((string) $data['name']);
        $categoryId = !empty($data['category_id']) && is_numeric($data['category_id']) ? (int) $data['category_id'] : null;

        if ($categoryId !== null) {
            $category = $this->catRepo->find($categoryId);
            if (!$category) {
                return $this->error('Selected category does not exist.', 422);
            }
        }

        $payload = [
            'category_id' => $categoryId,
            'name' => $name,
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
        ];

        $groupId = (int) $this->specRepo->createGroup($payload);
        $group = $this->specRepo->findGroup($groupId);

        $this->logAdminAction($adminId, 'create_group', $groupId, "Created specification group '{$name}'");

        return $this->success($group, 'Specification group created successfully.', 201);
    }

    public function updateGroup(int $id, array $data, ?int $adminId = null): array
    {
        $group = $this->specRepo->findGroup($id);
        if (!$group) {
            return $this->error('Specification group not found.', 404);
        }

        $validator = Validator::make($data, [
            'name' => 'required|min:2|max:100',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $name = trim((string) $data['name']);
        $categoryId = !empty($data['category_id']) && is_numeric($data['category_id']) ? (int) $data['category_id'] : null;

        if ($categoryId !== null) {
            $category = $this->catRepo->find($categoryId);
            if (!$category) {
                return $this->error('Selected category does not exist.', 422);
            }
        }

        $payload = [
            'category_id' => $categoryId,
            'name' => $name,
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
        ];

        $this->specRepo->updateGroup($id, $payload);
        $updated = $this->specRepo->findGroup($id);

        $this->logAdminAction($adminId, 'update_group', $id, "Updated specification group '{$name}'");

        return $this->success($updated, 'Specification group updated successfully.');
    }

    public function deleteGroup(int $id, ?int $adminId = null): array
    {
        $group = $this->specRepo->findGroup($id);
        if (!$group) {
            return $this->error('Specification group not found.', 404);
        }

        $this->specRepo->deleteGroup($id);

        $this->logAdminAction($adminId, 'delete_group', $id, "Deleted specification group '{$group->name}'");

        return $this->success(null, 'Specification group deleted successfully.');
    }

    // ----------------------------------------------------
    // Specification Fields
    // ----------------------------------------------------

    public function getFieldsByGroup(int $groupId): array
    {
        return $this->specRepo->getFieldsByGroup($groupId);
    }

    public function getField(int $id): ?SpecificationField
    {
        return $this->specRepo->findField($id);
    }

    public function createField(array $data, ?int $adminId = null): array
    {
        $validator = Validator::make($data, [
            'group_id' => 'required|numeric',
            'name' => 'required|min:2|max:100',
            'field_type' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $groupId = (int) $data['group_id'];
        $group = $this->specRepo->findGroup($groupId);
        if (!$group) {
            return $this->error('Specification group does not exist.', 404);
        }

        $fieldType = in_array($data['field_type'] ?? '', ['text', 'number', 'select', 'boolean'], true)
            ? $data['field_type']
            : 'text';

        $payload = [
            'group_id' => $groupId,
            'name' => trim((string) $data['name']),
            'field_type' => $fieldType,
            'options' => !empty($data['options']) ? trim((string) $data['options']) : null,
            'unit' => !empty($data['unit']) ? trim((string) $data['unit']) : null,
            'is_filterable' => !empty($data['is_filterable']) ? 1 : 0,
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
        ];

        $fieldId = (int) $this->specRepo->createField($payload);
        $field = $this->specRepo->findField($fieldId);

        $this->logAdminAction($adminId, 'create_field', $fieldId, "Created specification field '{$field->name}' in group '{$group->name}'");

        return $this->success($field, 'Specification field created successfully.', 201);
    }

    public function updateField(int $id, array $data, ?int $adminId = null): array
    {
        $field = $this->specRepo->findField($id);
        if (!$field) {
            return $this->error('Specification field not found.', 404);
        }

        $validator = Validator::make($data, [
            'name' => 'required|min:2|max:100',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $groupId = !empty($data['group_id']) ? (int) $data['group_id'] : (int) $field->group_id;
        $fieldType = in_array($data['field_type'] ?? $field->field_type, ['text', 'number', 'select', 'boolean'], true)
            ? ($data['field_type'] ?? $field->field_type)
            : 'text';

        $payload = [
            'group_id' => $groupId,
            'name' => trim((string) $data['name']),
            'field_type' => $fieldType,
            'options' => isset($data['options']) ? trim((string) $data['options']) : $field->options,
            'unit' => isset($data['unit']) ? trim((string) $data['unit']) : $field->unit,
            'is_filterable' => isset($data['is_filterable']) ? (!empty($data['is_filterable']) ? 1 : 0) : $field->is_filterable,
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : (int) $field->sort_order,
        ];

        $this->specRepo->updateField($id, $payload);
        $updated = $this->specRepo->findField($id);

        $this->logAdminAction($adminId, 'update_field', $id, "Updated specification field '{$updated->name}'");

        return $this->success($updated, 'Specification field updated successfully.');
    }

    public function deleteField(int $id, ?int $adminId = null): array
    {
        $field = $this->specRepo->findField($id);
        if (!$field) {
            return $this->error('Specification field not found.', 404);
        }

        $this->specRepo->deleteField($id);

        $this->logAdminAction($adminId, 'delete_field', $id, "Deleted specification field '{$field->name}'");

        return $this->success(null, 'Specification field deleted successfully.');
    }

    // ----------------------------------------------------
    // Dynamic Template for Category & Product Values
    // ----------------------------------------------------

    public function getTemplateForCategory(?int $categoryId): array
    {
        return $this->specRepo->getTemplateForCategory($categoryId);
    }

    public function getProductSpecifications(int $productId): array
    {
        return $this->specRepo->getProductSpecifications($productId);
    }

    public function assignProductSpecifications(int $productId, array $specValues, ?int $adminId = null): array
    {
        $count = 0;
        foreach ($specValues as $fieldId => $value) {
            if ($value !== null && $value !== '') {
                $this->specRepo->saveProductSpecification($productId, (int) $fieldId, (string) $value);
                $count++;
            }
        }

        $this->logAdminAction($adminId, 'assign_specs', $productId, "Updated {$count} specification values for product #{$productId}");

        return $this->success(['assigned_count' => $count], "Assigned {$count} specifications successfully.");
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
                VALUES (:aid, :action, 'specification', :tid, :desc, :ip)")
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
}
