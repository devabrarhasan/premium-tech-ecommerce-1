<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Security\Hash;
use App\Core\Session;
use App\Models\Admin;
use App\Repositories\AdminRepository;
use App\Validators\Validator;

class AdminAuthService extends BaseService
{
    private AdminRepository $adminRepository;

    public function __construct(?AdminRepository $adminRepository = null)
    {
        $this->adminRepository = $adminRepository ?? new AdminRepository();
    }

    /**
     * Authenticate administrator credentials.
     */
    public function login(string $email, string $password, string $ip = '127.0.0.1'): array
    {
        $email = strtolower(trim($email));

        $validator = Validator::make(['email' => $email, 'password' => $password], [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error('Please provide a valid administrator email and password.', 422, $validator->errors());
        }

        $admin = $this->adminRepository->findByEmail($email);

        if (!$admin || !Hash::check($password, (string) $admin->password)) {
            return $this->error('Invalid administrator credentials.', 401);
        }

        if (!$admin->isActive()) {
            return $this->error('Administrator account is inactive. Access denied.', 403);
        }

        // Update login metadata
        $this->adminRepository->updateLastLogin((int) $admin->id, $ip);

        // Record in admin audit log (PRD Section 141)
        try {
            $db = Database::getConnection();
            $db->prepare("INSERT INTO `admin_logs` (`admin_id`, `action`, `target_type`, `target_id`, `description`, `ip_address`) 
                VALUES (:aid, 'login', 'auth', :tid, 'Administrator logged in successfully', :ip)")
                ->execute([
                    'aid' => $admin->id,
                    'tid' => $admin->id,
                    'ip' => $ip,
                ]);
        } catch (\Throwable $e) {
            // Non-critical audit logging failure should not halt login
        }

        // Establish admin session
        $this->establishAdminSession($admin);

        return $this->success($admin, 'Administrator logged in successfully');
    }

    /**
     * Terminate administrator session.
     */
    public function logout(): void
    {
        Session::remove('admin_id');
        Session::remove('admin_name');
        Session::remove('admin_email');
        Session::remove('admin_role');
        Session::remove('admin_intended_url');
        Session::regenerate(true);
    }

    /**
     * Get currently authenticated administrator.
     */
    public function admin(): ?Admin
    {
        $adminId = Session::get('admin_id');
        if (!$adminId) {
            return null;
        }

        return $this->adminRepository->find((int) $adminId);
    }

    /**
     * Check if administrator is currently authenticated.
     */
    public function check(): bool
    {
        return Session::has('admin_id') && Session::get('admin_id') !== null;
    }

    private function establishAdminSession(Admin $admin): void
    {
        Session::regenerate(true);
        Session::set('admin_id', (int) $admin->id);
        Session::set('admin_name', (string) $admin->name);
        Session::set('admin_email', (string) $admin->email);
        Session::set('admin_role', (string) $admin->role);
    }
}
