<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Repositories\ProductQuestionRepository;
use App\Repositories\NotificationRepository;

class AdminQuestionController extends Controller
{
    protected ProductQuestionRepository $questionRepo;
    protected NotificationRepository $notifRepo;

    public function __construct()
    {
        $this->questionRepo = new ProductQuestionRepository();
        $this->notifRepo = new NotificationRepository();
    }

    /**
     * Display the Asked Questions moderation page.
     */
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $filters = [
            'status' => $request->query('status', ''),
            'search' => $request->query('search', ''),
        ];

        $questions = $this->questionRepo->getAllForAdmin($filters, $perPage, $offset);
        $total = $this->questionRepo->countForAdmin($filters);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $pendingCount = $this->questionRepo->countPending();
        $answeredCount = $this->questionRepo->countAnswered();
        $totalAll = $this->questionRepo->countTotal();

        return $this->view('admin/questions/index', [
            'pageTitle' => 'Asked Questions — ' . config('app.name', 'TechStore') . ' Admin',
            'questions' => $questions,
            'total' => $total,
            'totalAll' => $totalAll,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'perPage' => $perPage,
            'filters' => $filters,
            'pendingCount' => $pendingCount,
            'answeredCount' => $answeredCount,
        ], 'layouts/admin');
    }

    /**
     * Submit or update an answer to a question.
     */
    public function answer(Request $request, int|string $id): Response
    {
        $questionId = (int) $id;
        $question = $this->questionRepo->findWithProduct($questionId);

        if (!$question) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => 'Question not found.'], 404);
            }
            Session::flash('error', 'Question not found.');
            return $this->redirect('/admin/questions');
        }

        $answer = trim((string) $request->input('answer', ''));
        if (empty($answer)) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => 'Answer cannot be empty.'], 422);
            }
            Session::flash('error', 'Answer cannot be empty.');
            return $this->redirect('/admin/questions');
        }

        $admin = Session::get('admin');
        $adminId = is_array($admin) ? (int) ($admin['id'] ?? 1) : (is_object($admin) ? (int) ($admin->id ?? 1) : 1);

        $success = $this->questionRepo->answerQuestion($questionId, $answer, $adminId);

        if ($success) {
            // Notify customer if question was asked by a registered user
            if (!empty($question->user_id)) {
                try {
                    $this->notifRepo->createNotification(
                        (int) $question->user_id,
                        'question',
                        'Question Answered!',
                        "Your question about '{$question->product_name}' has been answered by the store team.",
                        "/product/{$question->product_slug}#tab-questions"
                    );
                } catch (\Throwable $e) {}
            }

            if ($request->isAjax()) {
                return Response::json([
                    'success' => true,
                    'message' => 'Answer published successfully.',
                    'answer' => $answer,
                    'answered_at' => date('d M Y, h:i A'),
                ]);
            }

            Session::flash('success', 'Answer published successfully.');
        } else {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => 'Failed to save answer.'], 500);
            }
            Session::flash('error', 'Failed to save answer.');
        }

        return $this->redirect('/admin/questions');
    }

    /**
     * Delete a question.
     */
    public function delete(Request $request, int|string $id): Response
    {
        $questionId = (int) $id;
        $success = $this->questionRepo->deleteQuestion($questionId);

        if ($request->isAjax()) {
            return Response::json([
                'success' => $success,
                'message' => $success ? 'Question deleted successfully.' : 'Failed to delete question.',
            ]);
        }

        if ($success) {
            Session::flash('success', 'Question deleted successfully.');
        } else {
            Session::flash('error', 'Failed to delete question.');
        }

        return $this->redirect('/admin/questions');
    }
}
