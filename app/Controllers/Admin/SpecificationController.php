<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\CategoryService;
use App\Services\SpecificationService;

class SpecificationController extends Controller
{
    private SpecificationService $specService;
    private CategoryService $categoryService;

    public function __construct(
        ?SpecificationService $specService = null,
        ?CategoryService $categoryService = null
    ) {
        $this->specService = $specService ?? new SpecificationService();
        $this->categoryService = $categoryService ?? new CategoryService();
    }

    public function index(Request $request): Response
    {
        $rawCatId = $request->query('category_id', null);
        $categoryId = is_numeric($rawCatId) ? (int) $rawCatId : null;

        // Fetch groups with nested fields
        $groups = $this->specService->listGroups($categoryId);
        $groupsWithFields = [];

        foreach ($groups as $group) {
            $groupArray = $group->toArray();
            $groupArray['fields'] = $this->specService->getFieldsByGroup((int) $group->id);
            $groupsWithFields[] = $groupArray;
        }

        $categories = $this->categoryService->list();

        return $this->view('admin/specifications/index', [
            'pageTitle' => 'Dynamic Specifications - ' . config('app.name') . ' Admin',
            'groups' => $groupsWithFields,
            'categories' => $categories,
            'selectedCategoryId' => $categoryId,
        ], 'layouts/admin');
    }

    // ----------------------------------------------------
    // Specification Groups Handlers
    // ----------------------------------------------------

    public function createGroup(Request $request): Response
    {
        $categories = $this->categoryService->list();
        $selectedCatId = $request->query('category_id', null);

        return $this->view('admin/specifications/group_form', [
            'pageTitle' => 'Add Specification Group - ' . config('app.name') . ' Admin',
            'group' => null,
            'categories' => $categories,
            'selectedCatId' => $selectedCatId,
            'mode' => 'create',
        ], 'layouts/admin');
    }

    public function storeGroup(Request $request): Response
    {
        $result = $this->specService->createGroup($request->all());

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }
            Session::flash('error', $result['message']);
            return $this->redirect('/admin/specifications/groups/create');
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, 201);
        }

        Session::flash('success', 'Specification group created successfully.');
        return $this->redirect('/admin/specifications');
    }

    public function editGroup(Request $request, string|int $id): Response
    {
        $group = $this->specService->getGroup((int) $id);
        if (!$group) {
            Session::flash('error', 'Specification group not found.');
            return $this->redirect('/admin/specifications');
        }

        $categories = $this->categoryService->list();

        return $this->view('admin/specifications/group_form', [
            'pageTitle' => 'Edit Specification Group - ' . config('app.name') . ' Admin',
            'group' => $group,
            'categories' => $categories,
            'selectedCatId' => $group->category_id,
            'mode' => 'edit',
        ], 'layouts/admin');
    }

    public function updateGroup(Request $request, string|int $id): Response
    {
        $result = $this->specService->updateGroup((int) $id, $request->all());

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }
            Session::flash('error', $result['message']);
            return $this->redirect("/admin/specifications/groups/{$id}/edit");
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result);
        }

        Session::flash('success', 'Specification group updated successfully.');
        return $this->redirect('/admin/specifications');
    }

    public function deleteGroup(Request $request, string|int $id): Response
    {
        $result = $this->specService->deleteGroup((int) $id);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, $result['success'] ? 200 : 400);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/specifications');
    }

    // ----------------------------------------------------
    // Specification Fields Handlers
    // ----------------------------------------------------

    public function createField(Request $request, string|int $groupId): Response
    {
        $group = $this->specService->getGroup((int) $groupId);
        if (!$group) {
            Session::flash('error', 'Specification group not found.');
            return $this->redirect('/admin/specifications');
        }

        $allGroups = $this->specService->listGroups();

        return $this->view('admin/specifications/field_form', [
            'pageTitle' => 'Add Specification Field - ' . config('app.name') . ' Admin',
            'field' => null,
            'targetGroup' => $group,
            'allGroups' => $allGroups,
            'mode' => 'create',
        ], 'layouts/admin');
    }

    public function storeField(Request $request, string|int $groupId): Response
    {
        $data = $request->all();
        $data['group_id'] = (int) $groupId;

        $result = $this->specService->createField($data);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }
            Session::flash('error', $result['message']);
            return $this->redirect("/admin/specifications/groups/{$groupId}/fields/create");
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, 201);
        }

        Session::flash('success', 'Specification field added successfully.');
        return $this->redirect('/admin/specifications');
    }

    public function editField(Request $request, string|int $id): Response
    {
        $field = $this->specService->getField((int) $id);
        if (!$field) {
            Session::flash('error', 'Specification field not found.');
            return $this->redirect('/admin/specifications');
        }

        $allGroups = $this->specService->listGroups();

        return $this->view('admin/specifications/field_form', [
            'pageTitle' => 'Edit Specification Field - ' . config('app.name') . ' Admin',
            'field' => $field,
            'targetGroup' => null,
            'allGroups' => $allGroups,
            'mode' => 'edit',
        ], 'layouts/admin');
    }

    public function updateField(Request $request, string|int $id): Response
    {
        $result = $this->specService->updateField((int) $id, $request->all());

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }
            Session::flash('error', $result['message']);
            return $this->redirect("/admin/specifications/fields/{$id}/edit");
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result);
        }

        Session::flash('success', 'Specification field updated successfully.');
        return $this->redirect('/admin/specifications');
    }

    public function deleteField(Request $request, string|int $id): Response
    {
        $result = $this->specService->deleteField((int) $id);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, $result['success'] ? 200 : 400);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/specifications');
    }

    /**
     * AJAX/JSON endpoint returning full specification template for a category.
     */
    public function categoryFields(Request $request, string|int $categoryId): Response
    {
        $catId = is_numeric($categoryId) ? (int) $categoryId : null;
        $template = $this->specService->getTemplateForCategory($catId);

        return $this->json([
            'status' => 'success',
            'category_id' => $catId,
            'groups' => $template,
        ]);
    }
}
