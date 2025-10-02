<?php
class Auth {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login($email, $password) {
        $user = $this->userModel->findByEmail($email);
        
        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            return false;
        }

        if (!$this->userModel->isActive($user['id'])) {
            return false;
        }

        $this->setUserSession($user);
        return $user;
    }

    public function logout() {
        session_unset();
        session_destroy();
        
        // Start new session for flash messages
        session_start();
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            $this->redirectToLogin();
            exit();
        }
    }

    public function requireRole($role) {
        $this->requireLogin();
        
        if (!$this->hasRole($role)) {
            $this->redirect('/public/index.php?error=access_denied');
            exit();
        }
    }

    public function hasRole($role) {
        if (!$this->isLoggedIn()) {
            return false;
        }

        return $this->userModel->hasRole($_SESSION['user_id'], $role);
    }

    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return $this->userModel->findById($_SESSION['user_id']);
    }

    public function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    public function getCurrentUserRoles() {
        $user = $this->getCurrentUser();
        return $user ? explode(',', $user['roles']) : [];
    }

    private function setUserSession($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_roles'] = $user['roles'];
        
        // Regenerate session ID for security
        session_regenerate_id(true);
    }

    public function redirectToLogin() {
        header('Location: ' . BASE_URL . 'public/login.php');
        exit();
    }

    public function redirect($path) {
        $url = (strpos($path, 'http') === 0) ? $path : BASE_URL . ltrim($path, '/');
        header('Location: ' . $url);
        exit();
    }

    public function setFlashMessage($type, $message) {
        $_SESSION['flash'][$type] = $message;
    }

    public function getFlashMessage($type) {
        $message = $_SESSION['flash'][$type] ?? null;
        unset($_SESSION['flash'][$type]);
        return $message;
    }

    public function hasFlashMessage($type) {
        return isset($_SESSION['flash'][$type]);
    }

    public function getAllFlashMessages() {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $messages;
    }

    public function generateCsrfToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public function validateCsrfToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public function register($data) {
        // Check if email already exists
        if ($this->userModel->findByEmail($data['email'])) {
            return ['success' => false, 'message' => 'Користувач з таким email вже існує'];
        }

        // Validate data
        if (empty($data['first_name']) || empty($data['last_name']) || 
            empty($data['email']) || empty($data['password']) || empty($data['workplace'])) {
            return ['success' => false, 'message' => 'Всі поля є обов\'язковими'];
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Невірний формат email'];
        }

        if (strlen($data['password']) < 6) {
            return ['success' => false, 'message' => 'Пароль повинен містити мінімум 6 символів'];
        }

        $userId = $this->userModel->create($data);
        
        if ($userId) {
            return ['success' => true, 'message' => 'Реєстрація успішна', 'user_id' => $userId];
        } else {
            return ['success' => false, 'message' => 'Помилка при реєстрації'];
        }
    }
}
?>