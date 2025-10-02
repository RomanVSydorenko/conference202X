<?php
class AdminController extends BaseController {
    
    public function __construct() {
        parent::__construct();
        $this->auth->requireRole('admin');
    }
    
    public function dashboard() {
        $stats = $this->getStatistics();
        $this->renderLayout('admin/dashboard', ['stats' => $stats]);
    }
    
    public function users() {
        $users = $this->userModel->getAllWithRoles();
        $this->renderLayout('admin/users', ['users' => $users]);
    }
    
    public function showCreateUser() {
        $this->renderLayout('admin/user_form', ['user' => null, 'action' => 'create']);
    }
    
    public function createUser() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/users.php');
        }
        
        $this->validateCsrf();
        
        $data = [
            'first_name' => $this->sanitizeInput($_POST['first_name'] ?? ''),
            'last_name' => $this->sanitizeInput($_POST['last_name'] ?? ''),
            'email' => $this->sanitizeInput($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'workplace' => $this->sanitizeInput($_POST['workplace'] ?? ''),
            'roles' => implode(',', $_POST['roles'] ?? ['user'])
        ];
        
        $errors = $this->validateRequired(['first_name', 'last_name', 'email', 'password', 'workplace'], $data);
        
        if (!$this->validateEmail($data['email'])) {
            $errors[] = 'Невірний формат email';
        }
        
        if (strlen($data['password']) < 6) {
            $errors[] = 'Пароль повинен містити мінімум 6 символів';
        }
        
        if ($this->userModel->findByEmail($data['email'])) {
            $errors[] = 'Користувач з таким email вже існує';
        }
        
        if (!empty($errors)) {
            $this->auth->setFlashMessage('error', implode('<br>', $errors));
            $this->redirect('/admin/user_form.php');
        }
        
        $userId = $this->userModel->create($data);
        
        if ($userId) {
            $this->auth->setFlashMessage('success', 'Користувач успішно створений');
        } else {
            $this->auth->setFlashMessage('error', 'Помилка при створенні користувача');
        }
        
        $this->redirect('/admin/users.php');
    }
    
    public function showEditUser() {
        $id = $_GET['id'] ?? '';
        
        if (empty($id)) {
            $this->auth->setFlashMessage('error', 'Невірний ID користувача');
            $this->redirect('/admin/users.php');
        }
        
        $user = $this->userModel->findById($id);
        
        if (!$user) {
            $this->auth->setFlashMessage('error', 'Користувача не знайдено');
            $this->redirect('/admin/users.php');
        }
        
        $this->renderLayout('admin/user_form', ['user' => $user, 'action' => 'edit']);
    }
    
    public function editUser() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/users.php');
        }
        
        $this->validateCsrf();
        
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            $this->auth->setFlashMessage('error', 'Невірний ID користувача');
            $this->redirect('/admin/users.php');
        }
        
        $user = $this->userModel->findById($id);
        
        if (!$user) {
            $this->auth->setFlashMessage('error', 'Користувача не знайдено');
            $this->redirect('/admin/users.php');
        }
        
        $data = [
            'first_name' => $this->sanitizeInput($_POST['first_name'] ?? ''),
            'last_name' => $this->sanitizeInput($_POST['last_name'] ?? ''),
            'email' => $this->sanitizeInput($_POST['email'] ?? ''),
            'workplace' => $this->sanitizeInput($_POST['workplace'] ?? ''),
            'roles' => implode(',', $_POST['roles'] ?? ['user'])
        ];
        
        $errors = $this->validateRequired(['first_name', 'last_name', 'email', 'workplace'], $data);
        
        if (!$this->validateEmail($data['email'])) {
            $errors[] = 'Невірний формат email';
        }
        
        // Check if email exists for other users
        $existingUser = $this->userModel->findByEmail($data['email']);
        if ($existingUser && $existingUser['id'] != $id) {
            $errors[] = 'Користувач з таким email вже існує';
        }
        
        if (!empty($errors)) {
            $this->auth->setFlashMessage('error', implode('<br>', $errors));
            $this->redirect('/admin/user_form.php?id=' . $id);
        }
        
        if ($this->userModel->update($id, $data)) {
            $this->auth->setFlashMessage('success', 'Користувач успішно оновлений');
            
            // Reset password if requested
            if (!empty($_POST['reset_password'])) {
                $newPassword = bin2hex(random_bytes(4)); // Generate simple password
                $this->userModel->updatePassword($id, $newPassword);
                $this->auth->setFlashMessage('info', 'Новий пароль: ' . $newPassword);
            }
        } else {
            $this->auth->setFlashMessage('error', 'Помилка при оновленні користувача');
        }
        
        $this->redirect('/admin/users.php');
    }
    
    public function deleteUser() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/users.php');
        }
        
        $this->validateCsrf();
        
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            $this->auth->setFlashMessage('error', 'Невірний ID користувача');
            $this->redirect('/admin/users.php');
        }
        
        // Don't allow deletion of current user
        if ($id == $this->auth->getCurrentUserId()) {
            $this->auth->setFlashMessage('error', 'Не можна видалити себе');
            $this->redirect('/admin/users.php');
        }
        
        if ($this->userModel->delete($id)) {
            $this->auth->setFlashMessage('success', 'Користувач успішно видалений');
        } else {
            $this->auth->setFlashMessage('error', 'Помилка при видаленні користувача');
        }
        
        $this->redirect('/admin/users.php');
    }
    
    public function conferences() {
        $conferences = $this->conferenceModel->getAllWithOrganizer();
        $this->renderLayout('admin/conferences', ['conferences' => $conferences]);
    }
    
    public function showCreateConference() {
        $organizers = $this->userModel->getAllWithRoles();
        $this->renderLayout('admin/conference_form', [
            'conference' => null, 
            'action' => 'create',
            'organizers' => $organizers
        ]);
    }
    
    public function createConference() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/conferences.php');
        }
        
        $this->validateCsrf();
        
        $data = [
            'title' => $this->sanitizeInput($_POST['title'] ?? ''),
            'organizer_email' => $this->sanitizeInput($_POST['organizer_email'] ?? ''),
            'status' => $_POST['status'] ?? 'draft',
            'visibility' => $_POST['visibility'] ?? 'hidden',
            'description' => $this->sanitizeInput($_POST['description'] ?? ''),
            'start_date' => $_POST['start_date'] ?? null,
            'end_date' => $_POST['end_date'] ?? null,
            'location' => $this->sanitizeInput($_POST['location'] ?? ''),
            'max_participants' => !empty($_POST['max_participants']) ? intval($_POST['max_participants']) : null,
            'created_by' => $this->auth->getCurrentUserId()
        ];
        
        $errors = $this->validateRequired(['title', 'organizer_email'], $data);
        
        if (!$this->validateEmail($data['organizer_email'])) {
            $errors[] = 'Невірний формат email організатора';
        }
        
        // Handle logo upload
        $logoFilename = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadResult = FileUpload::uploadImage($_FILES['logo'], 'conferences/');
            
            if (!$uploadResult['success']) {
                $errors[] = 'Помилка завантаження логотипу: ' . $uploadResult['message'];
            } else {
                $logoFilename = $uploadResult['filename'];
            }
        }
        
        if (!empty($errors)) {
            // Delete uploaded logo if there were validation errors
            if ($logoFilename) {
                FileUpload::deleteImage('conferences/' . $logoFilename);
            }
            $this->auth->setFlashMessage('error', implode('<br>', $errors));
            $this->redirect('/admin/conference_form.php');
        }
        
        // Add logo to data if uploaded
        if ($logoFilename) {
            $data['logo'] = $logoFilename;
        }
        
        $conferenceId = $this->conferenceModel->create($data);
        
        if ($conferenceId) {
            $this->auth->setFlashMessage('success', 'Конференція успішно створена');
        } else {
            // Delete uploaded logo if database creation failed
            if ($logoFilename) {
                FileUpload::deleteImage('conferences/' . $logoFilename);
            }
            $this->auth->setFlashMessage('error', 'Помилка при створенні конференції');
        }
        
        $this->redirect('/admin/conferences.php');
    }
    
    public function showEditConference() {
        $id = $_GET['id'] ?? '';
        
        if (empty($id)) {
            $this->auth->setFlashMessage('error', 'Невірний ID конференції');
            $this->redirect('/admin/conferences.php');
        }
        
        $conference = $this->conferenceModel->findById($id);
        
        if (!$conference) {
            $this->auth->setFlashMessage('error', 'Конференцію не знайдено');
            $this->redirect('/admin/conferences.php');
        }
        
        $organizers = $this->userModel->getAllWithRoles();
        $this->renderLayout('admin/conference_form', [
            'conference' => $conference, 
            'action' => 'edit',
            'organizers' => $organizers
        ]);
    }
    
    public function editConference() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/conferences.php');
        }
        
        $this->validateCsrf();
        
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            $this->auth->setFlashMessage('error', 'Невірний ID конференції');
            $this->redirect('/admin/conferences.php');
        }
        
        $data = [
            'title' => $this->sanitizeInput($_POST['title'] ?? ''),
            'organizer_email' => $this->sanitizeInput($_POST['organizer_email'] ?? ''),
            'status' => $_POST['status'] ?? 'draft',
            'visibility' => $_POST['visibility'] ?? 'hidden',
            'description' => $this->sanitizeInput($_POST['description'] ?? ''),
            'start_date' => $_POST['start_date'] ?? null,
            'end_date' => $_POST['end_date'] ?? null,
            'location' => $this->sanitizeInput($_POST['location'] ?? ''),
            'max_participants' => !empty($_POST['max_participants']) ? intval($_POST['max_participants']) : null
        ];
        
        $errors = $this->validateRequired(['title', 'organizer_email'], $data);
        
        if (!$this->validateEmail($data['organizer_email'])) {
            $errors[] = 'Невірний формат email організатора';
        }
        
        if (!empty($errors)) {
            $this->auth->setFlashMessage('error', implode('<br>', $errors));
            $this->redirect('/admin/conference_form.php?id=' . $id);
        }
        
        if ($this->conferenceModel->update($id, $data)) {
            $this->auth->setFlashMessage('success', 'Конференція успішно оновлена');
        } else {
            $this->auth->setFlashMessage('error', 'Помилка при оновленні конференції');
        }
        
        $this->redirect('/admin/conferences.php');
    }
    
    public function deleteConference() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/conferences.php');
        }
        
        $this->validateCsrf();
        
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            $this->auth->setFlashMessage('error', 'Невірний ID конференції');
            $this->redirect('/admin/conferences.php');
        }
        
        if ($this->conferenceModel->delete($id)) {
            $this->auth->setFlashMessage('success', 'Конференція успішно видалена');
        } else {
            $this->auth->setFlashMessage('error', 'Помилка при видаленні конференції');
        }
        
        $this->redirect('/admin/conferences.php');
    }
    
    private function getStatistics() {
        $userStats = [
            'total' => $this->userModel->count(),
            'admins' => count(array_filter($this->userModel->getAllWithRoles(), function($user) {
                return strpos($user['roles'], 'admin') !== false;
            })),
            'organizers' => count(array_filter($this->userModel->getAllWithRoles(), function($user) {
                return strpos($user['roles'], 'organizer') !== false;
            }))
        ];
        
        $conferenceStats = $this->conferenceModel->getStatistics();
        
        return [
            'users' => $userStats,
            'conferences' => $conferenceStats
        ];
    }
    
    public function deleteUserPhoto() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/users.php');
        }
        
        $this->validateCsrf();
        
        $userId = $_POST['user_id'] ?? '';
        
        if (empty($userId)) {
            $this->auth->setFlashMessage('error', 'Невірний ID користувача');
            $this->redirect('/admin/users.php');
        }
        
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            $this->auth->setFlashMessage('error', 'Користувача не знайдено');
            $this->redirect('/admin/users.php');
        }
        
        if (!empty($user['photo'])) {
            // Delete file from filesystem
            FileUpload::deleteImage('profiles/' . $user['photo']);
            
            // Remove photo from database
            if ($this->userModel->updatePhoto($userId, null)) {
                $this->auth->setFlashMessage('success', 'Фото користувача видалено');
            } else {
                $this->auth->setFlashMessage('error', 'Помилка при видаленні фото');
            }
        } else {
            $this->auth->setFlashMessage('info', 'У користувача немає фото для видалення');
        }
        
        $this->redirect('/admin/edit_user.php?id=' . $userId);
    }
}
?>