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
    
    public function showProfile() {
        if (!$this->auth->isLoggedIn()) {
            $this->redirect('/login.php');
        }
        
        $user = $this->userModel->findById($this->auth->getCurrentUserId());
        
        if (!$user) {
            $this->auth->setFlashMessage('error', 'Користувача не знайдено');
            $this->redirect('/login.php');
        }
        
        $this->renderLayout('profile/show', ['user' => $user]);
    }
    
    public function editProfile() {
        if (!$this->auth->isLoggedIn()) {
            $this->redirect('/login.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->updateProfile();
            return;
        }
        
        $user = $this->userModel->findById($this->auth->getCurrentUserId());
        
        if (!$user) {
            $this->auth->setFlashMessage('error', 'Користувача не знайдено');
            $this->redirect('/login.php');
        }
        
        $this->renderLayout('profile/edit', ['user' => $user]);
    }
    
    public function updateProfile() {
        if (!$this->auth->isLoggedIn()) {
            $this->redirect('/login.php');
        }
        
        $this->validateCsrf();
        
        $userId = $this->auth->getCurrentUserId();
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            $this->auth->setFlashMessage('error', 'Користувача не знайдено');
            $this->redirect('/login.php');
        }
        
        $data = [
            'first_name' => $this->sanitizeInput($_POST['first_name'] ?? ''),
            'last_name' => $this->sanitizeInput($_POST['last_name'] ?? ''),
            'email' => $this->sanitizeInput($_POST['email'] ?? ''),
            'workplace' => $this->sanitizeInput($_POST['workplace'] ?? ''),
            'roles' => $user['roles'] // Keep existing roles
        ];
        
        $errors = $this->validateRequired(['first_name', 'last_name', 'email', 'workplace'], $data);
        
        if (!$this->validateEmail($data['email'])) {
            $errors[] = 'Невірний формат email';
        }
        
        // Check if email exists for other users
        $existingUser = $this->userModel->findByEmail($data['email']);
        if ($existingUser && $existingUser['id'] != $userId) {
            $errors[] = 'Користувач з таким email вже існує';
        }
        
        if (!empty($errors)) {
            $this->auth->setFlashMessage('error', implode('<br>', $errors));
            $this->redirect('/profile_edit.php');
        }
        
        if ($this->userModel->update($userId, $data)) {
            $this->auth->setFlashMessage('success', 'Профіль успішно оновлено');
        } else {
            $this->auth->setFlashMessage('error', 'Помилка при оновленні профілю');
        }
        
        $this->redirect('/profile.php');
    }
    
    public function changePassword() {
        if (!$this->auth->isLoggedIn()) {
            $this->redirect('/login.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->updatePassword();
            return;
        }
        
        $this->renderLayout('profile/change_password');
    }
    
    public function updatePassword() {
        if (!$this->auth->isLoggedIn()) {
            $this->redirect('/login.php');
        }
        
        $this->validateCsrf();
        
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        $errors = [];
        
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $errors[] = 'Всі поля є обов\'язковими';
        }
        
        if (strlen($newPassword) < 6) {
            $errors[] = 'Новий пароль повинен містити мінімум 6 символів';
        }
        
        if ($newPassword !== $confirmPassword) {
            $errors[] = 'Підтвердження пароля не співпадає';
        }
        
        // Verify current password
        $userId = $this->auth->getCurrentUserId();
        $user = $this->userModel->findById($userId);
        
        if (!$user || !password_verify($currentPassword, $user['password'])) {
            $errors[] = 'Поточний пароль невірний';
        }
        
        if (!empty($errors)) {
            $this->auth->setFlashMessage('error', implode('<br>', $errors));
            $this->redirect('/change_password.php');
        }
        
        if ($this->userModel->updatePassword($userId, $newPassword)) {
            $this->auth->setFlashMessage('success', 'Пароль успішно змінено');
        } else {
            $this->auth->setFlashMessage('error', 'Помилка при зміні пароля');
        }
        
        $this->redirect('/profile.php');
    }
    
    public function uploadPhoto() {
        if (!$this->auth->isLoggedIn()) {
            $this->redirect('/login.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/profile.php');
        }
        
        $this->validateCsrf();
        
        $userId = $this->auth->getCurrentUserId();
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            $this->auth->setFlashMessage('error', 'Користувача не знайдено');
            $this->redirect('/profile.php');
        }
        
        // Check if file was uploaded
        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
            $this->auth->setFlashMessage('error', 'Файл фото не було вибрано');
            $this->redirect('/profile.php');
        }
        
        // Upload photo
        $uploadResult = FileUpload::uploadImage($_FILES['photo'], 'profiles/', $user['photo'] ?? null);
        
        if (!$uploadResult['success']) {
            $this->auth->setFlashMessage('error', $uploadResult['message']);
            $this->redirect('/profile.php');
        }
        
        // Update user photo in database
        if ($this->userModel->updatePhoto($userId, $uploadResult['filename'])) {
            $this->auth->setFlashMessage('success', 'Фото профілю успішно оновлено');
        } else {
            // Delete uploaded file if database update failed
            FileUpload::deleteImage($uploadResult['path']);
            $this->auth->setFlashMessage('error', 'Помилка при оновленні фото в базі даних');
        }
        
        $this->redirect('/profile.php');
    }
    
    public function deletePhoto() {
        if (!$this->auth->isLoggedIn()) {
            $this->redirect('/login.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/profile.php');
        }
        
        $this->validateCsrf();
        
        $userId = $this->auth->getCurrentUserId();
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            $this->auth->setFlashMessage('error', 'Користувача не знайдено');
            $this->redirect('/profile.php');
        }
        
        if (!empty($user['photo'])) {
            // Delete file from filesystem
            FileUpload::deleteImage('profiles/' . $user['photo']);
            
            // Remove photo from database
            if ($this->userModel->updatePhoto($userId, null)) {
                $this->auth->setFlashMessage('success', 'Фото профілю видалено');
            } else {
                $this->auth->setFlashMessage('error', 'Помилка при видаленні фото');
            }
        }
        
        $this->redirect('/profile.php');
    }
}
?>