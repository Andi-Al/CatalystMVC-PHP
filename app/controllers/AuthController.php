<?php
/**
 * Authentication Controller
 * Handle login, register, logout
 */

class AuthController extends Controller {
    
    /**
     * Show login page
     */
    public function showLogin(): void {
        if (isLoggedIn()) {
            $this->redirect('/admin/dashboard');
            return;
        }
        
        $this->view('auth/login', [
            'title' => 'Login'
        ], 'auth');
    }
    
    /**
     * Process login
     */
    public function login(): void {
        if (isLoggedIn()) {
            $this->redirect('/admin/dashboard');
            return;
        }
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            setFlash('error', 'Email and password are required');
            $this->redirect('/login');
            return;
        }
        
        $userModel = new User();
        $user = $userModel->findByEmail($email);
        
        if (!$user || !password_verify($password, $user['password'])) {
            setFlash('error', 'Invalid email or password');
            $this->redirect('/login');
            return;
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        
        setFlash('success', 'Welcome back, ' . $user['name'] . '!');
        $this->redirect('/admin/dashboard');
    }
    
    /**
     * Show register page
     */
    public function showRegister(): void {
        if (isLoggedIn()) {
            $this->redirect('/admin/dashboard');
            return;
        }
        
        $this->view('auth/register', [
            'title' => 'Register'
        ], 'auth');
    }
    
    /**
     * Process registration
     */
    public function register(): void {
        if (isLoggedIn()) {
            $this->redirect('/admin/dashboard');
            return;
        }
        
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        
        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            setFlash('error', 'All fields are required');
            $this->redirect('/register');
            return;
        }
        
        if ($password !== $passwordConfirm) {
            setFlash('error', 'Passwords do not match');
            $this->redirect('/register');
            return;
        }
        
        $userModel = new User();
        
        if ($userModel->findByEmail($email)) {
            setFlash('error', 'Email already registered');
            $this->redirect('/register');
            return;
        }
        
        // Create user
        $userId = $userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user'
        ]);
        
        if ($userId) {
            setFlash('success', 'Registration successful! Please login.');
            $this->redirect('/login');
        } else {
            setFlash('error', 'Registration failed. Please try again.');
            $this->redirect('/register');
        }
    }
    
    /**
     * Logout
     */
    public function logout(): void {
        session_destroy();
        session_start(); // Start new session
        setFlash('success', 'You have been logged out');
        $this->redirect('/');
    }
}
