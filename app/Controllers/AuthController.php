<?php
class AuthController extends BaseController {
    
    public function showLogin() {
        if ($this->auth->isLoggedIn()) {
            $this->redirect('/index.php');
        }
        
        $this->renderLayout('auth/login', [], 'auth');
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login.php');
        }
        
        $email = $this->sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $this->auth->setFlashMessage('error', 'Email та пароль є обов\'язковими');
            $this->redirect('/login.php');
        }
        
        $user = $this->auth->login($email, $password);
        
        if ($user) {
            $this->auth->setFlashMessage('success', 'Успішний вхід до системи');
            
            // Redirect based on user role
            if ($this->auth->hasRole('admin')) {
                $this->redirect('/admin/dashboard.php');
            } else {
                $this->redirect('/index.php');
            }
        } else {
            $this->auth->setFlashMessage('error', 'Невірний email або пароль');
            $this->redirect('/login.php');
        }
    }
    
    public function logout() {
        $this->auth->logout();
        $this->auth->setFlashMessage('success', 'Ви успішно вийшли з системи');
        $this->redirect('/login.php');
    }
    
    public function showRegister() {
        if ($this->auth->isLoggedIn()) {
            $this->redirect('/index.php');
        }
        
        $this->renderLayout('auth/register', [], 'auth');
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/register.php');
        }
        
        $data = [
            'first_name' => $this->sanitizeInput($_POST['first_name'] ?? ''),
            'last_name' => $this->sanitizeInput($_POST['last_name'] ?? ''),
            'email' => $this->sanitizeInput($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'workplace' => $this->sanitizeInput($_POST['workplace'] ?? ''),
            'roles' => 'user' // Default role
        ];
        
        $result = $this->auth->register($data);
        
        if ($result['success']) {
            $this->auth->setFlashMessage('success', 'Реєстрація успішна! Тепер ви можете увійти');
            $this->redirect('/login.php');
        } else {
            $this->auth->setFlashMessage('error', $result['message']);
            $this->redirect('/register.php');
        }
    }
    
    public function showForgotPassword() {
        if ($this->auth->isLoggedIn()) {
            $this->redirect('/index.php');
        }
        
        $this->renderLayout('auth/forgot_password', [], 'auth');
    }
    
    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/forgot_password.php');
        }
        
        $email = $this->sanitizeInput($_POST['email'] ?? '');
        
        if (empty($email) || !$this->validateEmail($email)) {
            $this->auth->setFlashMessage('error', 'Введіть коректний email');
            $this->redirect('/forgot_password.php');
        }
        
        $user = $this->userModel->findByEmail($email);
        
        if ($user) {
            $token = $this->userModel->generateResetToken($email);
            
            if ($token) {
                // В реальному додатку тут би відправлялся email
                // Для демонстрації просто покажемо повідомлення
                $resetLink = BASE_URL . 'public/reset_password.php?token=' . $token;
                $this->auth->setFlashMessage('success', 
                    'Посилання для скидання паролю: <a href="' . $resetLink . '">' . $resetLink . '</a>');
            } else {
                $this->auth->setFlashMessage('error', 'Помилка при генерації токену');
            }
        } else {
            // Не розкриваємо інформацію про те, чи існує користувач
            $this->auth->setFlashMessage('success', 'Якщо користувач існує, посилання надіслано на email');
        }
        
        $this->redirect('/forgot_password.php');
    }
    
    public function showResetPassword() {
        if ($this->auth->isLoggedIn()) {
            $this->redirect('/index.php');
        }
        
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $this->auth->setFlashMessage('error', 'Невірний токен');
            $this->redirect('/login.php');
        }
        
        $this->renderLayout('auth/reset_password', ['token' => $token], 'auth');
    }
    
    public function resetPassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login.php');
        }
        
        $token = $this->sanitizeInput($_POST['token'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (empty($token) || empty($password) || empty($confirmPassword)) {
            $this->auth->setFlashMessage('error', 'Всі поля є обов\'язковими');
            $this->redirect('/reset_password.php?token=' . $token);
        }
        
        if ($password !== $confirmPassword) {
            $this->auth->setFlashMessage('error', 'Паролі не співпадають');
            $this->redirect('/reset_password.php?token=' . $token);
        }
        
        if (strlen($password) < 6) {
            $this->auth->setFlashMessage('error', 'Пароль повинен містити мінімум 6 символів');
            $this->redirect('/reset_password.php?token=' . $token);
        }
        
        if ($this->userModel->resetPassword($token, $password)) {
            $this->auth->setFlashMessage('success', 'Пароль успішно змінено');
            $this->redirect('/login.php');
        } else {
            $this->auth->setFlashMessage('error', 'Невірний або застарілий токен');
            $this->redirect('/forgot_password.php');
        }
    }
}
?>