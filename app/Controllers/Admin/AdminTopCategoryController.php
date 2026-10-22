<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\CategoryRepository;
use App\Repositories\TopCategoryRepository;

class AdminTopCategoryController extends Controller
{
    private TopCategoryRepository $topCategoryRepo;
    private CategoryRepository $categoryRepo;

    public function __construct(
        ?TopCategoryRepository $topCategoryRepo = null,
        ?CategoryRepository $categoryRepo = null
    ) {
        $this->topCategoryRepo = $topCategoryRepo ?? new TopCategoryRepository();
        $this->categoryRepo = $categoryRepo ?? new CategoryRepository();
    }

    /**
     * Display the Top Categories Management page (Max 4 slots).
     */
    public function index(Request $request): Response
    {
        // 1. Get all available catalog categories for dropdown
        $allCategories = $this->categoryRepo->getAllWithParents([]);

        // 2. Get current top category items
        $existingCards = $this->topCategoryRepo->getAll();

        // 3. Prepare exactly 4 slots (sort_order 1 to 4)
        $slots = [];
        for ($i = 1; $i <= 4; $i++) {
            $found = null;
            foreach ($existingCards as $card) {
                if ((int) $card->sort_order === $i) {
                    $found = $card;
                    break;
                }
            }
            // Fallback: match by index if sort_orders aren't 1..4
            if (!$found && isset($existingCards[$i - 1])) {
                $found = $existingCards[$i - 1];
            }
            $slots[$i] = $found;
        }

        return $this->view('admin/top_categories/index', [
            'pageTitle' => 'Top Categories Management — ' . config('app.name', 'TechStore') . ' Admin',
            'categories' => $allCategories,
            'slots' => $slots,
            'totalActive' => $this->topCategoryRepo->countActive(),
        ], 'layouts/admin');
    }

    /**
     * Save all 4 slots in batch.
     */
    public function save(Request $request): Response
    {
        $slotsData = $request->post('slots') ?? [];
        $isAjax = $this->wantsJson($request);

        $errors = [];
        $savedCount = 0;

        for ($i = 1; $i <= 4; $i++) {
            $slotInput = $slotsData[$i] ?? [];
            $slotId = !empty($slotInput['id']) ? (int) $slotInput['id'] : null;
            $catId = !empty($slotInput['category_id']) ? (int) $slotInput['category_id'] : null;
            $isActive = !empty($slotInput['is_active']) ? 1 : 0;
            $title = trim((string) ($slotInput['title'] ?? ''));
            $subtitle = trim((string) ($slotInput['subtitle'] ?? ''));
            $customUrl = trim((string) ($slotInput['custom_url'] ?? ''));
            $existingImage = trim((string) ($slotInput['existing_image'] ?? ''));

            // If slot has a category selected or is marked active, validate it
            if ($catId || $isActive || !empty($slotInput['has_configured'])) {
                if (!$catId) {
                    $errors[] = "Card #{$i}: Please select a valid Category.";
                    continue;
                }

                // Verify category exists in database
                $cat = $this->categoryRepo->find($catId);
                if (!$cat) {
                    $errors[] = "Card #{$i}: Selected category does not exist in the categories list.";
                    continue;
                }

                // Handle image upload for this slot
                $imagePath = $existingImage;
                $fileKey = 'image_file_' . $i;
                $uploadedFile = $_FILES[$fileKey] ?? null;

                if ($uploadedFile && !empty($uploadedFile['name']) && $uploadedFile['error'] === UPLOAD_ERR_OK) {
                    $newImage = $this->handleImageUpload($uploadedFile, $i);
                    if ($newImage) {
                        $imagePath = $newImage;
                    } else {
                        $errors[] = "Card #{$i}: Uploaded file must be a valid image (JPG, PNG, WebP, SVG, GIF).";
                        continue;
                    }
                }

                if (empty($imagePath)) {
                    $errors[] = "Card #{$i}: An image is required for the category card.";
                    continue;
                }

                // If title is left blank, default to Category's own name
                if (empty($title)) {
                    $title = $cat->name;
                }

                $cardPayload = [
                    'category_id' => $catId,
                    'title' => $title,
                    'subtitle' => $subtitle,
                    'image' => $imagePath,
                    'custom_url' => !empty($customUrl) ? $customUrl : null,
                    'sort_order' => $i,
                    'is_active' => $isActive,
                ];

                if ($slotId) {
                    $this->topCategoryRepo->updateCard($slotId, $cardPayload);
                } else {
                    $this->topCategoryRepo->createCard($cardPayload);
                }
                $savedCount++;
            }
        }

        if (!empty($errors)) {
            $errorMsg = implode('<br>', $errors);
            if ($isAjax) {
                return $this->json(['success' => false, 'error' => $errorMsg, 'errors' => $errors], 422);
            }
            Session::flash('error', $errorMsg);
            return $this->redirect('/admin/top-categories');
        }

        $successMsg = 'Top categories updated successfully! The homepage bestselling showcase has been updated.';
        if ($isAjax) {
            return $this->json([
                'success' => true,
                'message' => $successMsg,
                'saved_count' => $savedCount,
            ]);
        }

        Session::flash('success', $successMsg);
        return $this->redirect('/admin/top-categories');
    }

    /**
     * Save an individual slot (Quick Save).
     */
    public function saveSlot(Request $request): Response
    {
        $isAjax = $this->wantsJson($request);
        $slotNumber = (int) ($request->post('slot_number') ?? 1);
        if ($slotNumber < 1 || $slotNumber > 4) {
            $slotNumber = 1;
        }

        $slotId = $request->post('id') ? (int) $request->post('id') : null;
        $catId = $request->post('category_id') ? (int) $request->post('category_id') : null;
        $title = trim((string) ($request->post('title') ?? ''));
        $subtitle = trim((string) ($request->post('subtitle') ?? ''));
        $customUrl = trim((string) ($request->post('custom_url') ?? ''));
        $existingImage = trim((string) ($request->post('existing_image') ?? ''));
        $isActive = $request->post('is_active') ? 1 : 0;

        if (!$catId) {
            $msg = "Please select a valid Category from the list.";
            if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 422);
            Session::flash('error', $msg);
            return $this->redirect('/admin/top-categories');
        }

        // Validate category exists
        $cat = $this->categoryRepo->find($catId);
        if (!$cat) {
            $msg = "Selected category does not exist in categories.";
            if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 422);
            Session::flash('error', $msg);
            return $this->redirect('/admin/top-categories');
        }

        // Handle image upload
        $imagePath = $existingImage;
        $fileKey = 'image_file_' . $slotNumber;
        $file = $_FILES[$fileKey] ?? ($_FILES['image_file'] ?? null);

        if ($file && !empty($file['name']) && $file['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($file, $slotNumber);
            if ($uploaded) {
                $imagePath = $uploaded;
            } else {
                $msg = "Uploaded file must be a valid image format (PNG, JPG, WebP, SVG, GIF).";
                if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 422);
                Session::flash('error', $msg);
                return $this->redirect('/admin/top-categories');
            }
        }

        if (empty($imagePath)) {
            $msg = "An image is required for Card #{$slotNumber}.";
            if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 422);
            Session::flash('error', $msg);
            return $this->redirect('/admin/top-categories');
        }

        if (empty($title)) {
            $title = $cat->name;
        }

        $cardPayload = [
            'category_id' => $catId,
            'title' => $title,
            'subtitle' => $subtitle,
            'image' => $imagePath,
            'custom_url' => !empty($customUrl) ? $customUrl : null,
            'sort_order' => $slotNumber,
            'is_active' => $isActive,
        ];

        if (!$slotId) {
            $existingSlotCard = $this->topCategoryRepo->findBySlot($slotNumber);
            if ($existingSlotCard) {
                $slotId = (int) $existingSlotCard->id;
            }
        }

        if ($slotId) {
            $this->topCategoryRepo->updateCard($slotId, $cardPayload);
            $newId = $slotId;
        } else {
            $newId = $this->topCategoryRepo->createCard($cardPayload);
        }

        $autoUrl = url('/products?category=' . urlencode($cat->slug));
        $effectiveUrl = !empty($customUrl) ? $customUrl : $autoUrl;
        $totalActive = $this->topCategoryRepo->countActive();

        $msg = "Card #{$slotNumber} synced successfully!";
        if ($isAjax) {
            return $this->json([
                'success' => true,
                'message' => $msg,
                'card_id' => $newId,
                'image' => $imagePath,
                'image_url' => asset($imagePath),
                'title' => $title,
                'subtitle' => $subtitle,
                'category_name' => $cat->name,
                'category_slug' => $cat->slug,
                'effective_url' => $effectiveUrl,
                'is_active' => (bool) $isActive,
                'total_active' => $totalActive,
                'slot_number' => $slotNumber,
            ]);
        }

        Session::flash('success', $msg);
        return $this->redirect('/admin/top-categories');
    }

    /**
     * AJAX Live Toggle Active Status.
     */
    public function toggleStatus(Request $request): Response
    {
        $id = (int) ($request->post('id') ?? $request->input('id', 0));
        if ($id <= 0) {
            return $this->json(['success' => false, 'error' => 'Invalid card ID.'], 400);
        }

        $card = $this->topCategoryRepo->findById($id);
        if (!$card) {
            return $this->json(['success' => false, 'error' => 'Top category card not found.'], 404);
        }

        $this->topCategoryRepo->toggleActive($id);
        $updated = $this->topCategoryRepo->findById($id);
        $isActive = $updated ? (bool) $updated->is_active : false;
        $totalActive = $this->topCategoryRepo->countActive();

        return $this->json([
            'success' => true,
            'is_active' => $isActive,
            'total_active' => $totalActive,
            'message' => 'Status updated to ' . ($isActive ? 'Active' : 'Inactive') . '.',
        ]);
    }

    /**
     * Get live state of all 4 slots from DB for real-time preview sync.
     */
    public function getLiveSlots(Request $request): Response
    {
        $cards = $this->topCategoryRepo->getAll();
        $slots = [];
        for ($i = 1; $i <= 4; $i++) {
            $found = null;
            foreach ($cards as $c) {
                if ((int) $c->sort_order === $i) {
                    $found = $c;
                    break;
                }
            }
            if ($found) {
                $slots[$i] = [
                    'id' => (int) $found->id,
                    'category_id' => (int) $found->category_id,
                    'category_name' => $found->category_name,
                    'category_slug' => $found->category_slug,
                    'title' => $found->getEffectiveTitle(),
                    'subtitle' => $found->subtitle,
                    'image' => $found->image,
                    'image_url' => !empty($found->image) ? asset($found->image) : asset('/assets/images/bestselling/cat_laptop.png'),
                    'custom_url' => $found->custom_url,
                    'effective_url' => $found->getEffectiveUrl(),
                    'is_active' => $found->isActive(),
                    'sort_order' => (int) $found->sort_order,
                ];
            } else {
                $slots[$i] = null;
            }
        }

        return $this->json([
            'success' => true,
            'slots' => $slots,
            'total_active' => $this->topCategoryRepo->countActive(),
        ]);
    }

    /**
     * Image upload handler for top category cards.
     */
    private function handleImageUpload(array $file, int $slot): ?string
    {
        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        $uploadDir = ROOT_PATH . '/public/uploads/top-categories';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = 'top_cat_slot' . $slot . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $uploadDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            return '/uploads/top-categories/' . $filename;
        }

        return null;
    }

    private function wantsJson(Request $request): bool
    {
        $accept = (string) $request->header('Accept', '');
        return str_contains($accept, 'application/json') || $request->isAjax();
    }
}
