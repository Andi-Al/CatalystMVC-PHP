<?php
/**
 * Admin Controller
 * Handle admin dashboard and management
 */

class AdminController extends Controller {

    /**
     * Show dashboard
     */
    public function dashboard(): void {
        if (!isLoggedIn()) {
            setFlash('error', 'Please login to access admin panel');
            $this->redirect('/login');
            return;
        }

        $userModel = new User();

        $this->view('admin/dashboard', [
            'title' => 'Dashboard',
            'active' => 'dashboard',
            'totalUsers' => $userModel->count(),
            'activeSessions' => 1,
            'pendingTasks' => 0
        ], 'admin');
    }

    /**
     * Show users list
     */
    public function users(): void {
        if (!isAdmin()) {
            abort(403);
            return;
        }

        $userModel = new User();
        $users = $userModel->getAll();

        $this->view('admin/users', [
            'title' => 'Users',
            'active' => 'users',
            'users' => $users
        ], 'admin');
    }
}
