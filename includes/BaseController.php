<?php
class BaseController {
    protected $auth;
    protected $userModel;
    protected $conferenceModel;

    public function __construct() {
        $this->auth = new Auth();
        $this->userModel = new User();
        $this->conferenceModel = new Conference();
    }

    protected function render($view, $data = []) {
        extract($data);
        $auth = $this->auth;
        $currentUser = $this->auth->getCurrentUser();
        
        include __DIR__ . '/../app/Views/' . $view . '.php';
    }

    protected function renderLayout($view, $data = [], $layout = 'main') {
        extract($data);
        $auth = $this->auth;
        $currentUser = $this->auth->getCurrentUser();
        $pageContent = $view;
        
        include __DIR__ . '/../app/Views/layouts/' . $layout . '.php';
    }

    protected function redirect($path) {
        $this->auth->redirect($path);
    }

    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    protected function validateCsrf() {
        $token = $_POST['csrf_token'] ?? '';
        if (!$this->auth->validateCsrfToken($token)) {
            $this->auth->setFlashMessage('error', 'Невірний CSRF токен');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }
    }

    protected function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeInput'], $data);
        }
        return htmlspecialchars(strip_tags(trim($data)));
    }

    protected function validateRequired($fields, $data) {
        $errors = [];
        foreach ($fields as $field) {
            if (empty($data[$field])) {
                $errors[] = "Поле '{$field}' є обов'язковим";
            }
        }
        return $errors;
    }

    protected function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    protected function formatDate($date, $format = 'd.m.Y H:i') {
        if (!$date) return '-';
        return date($format, strtotime($date));
    }

    protected function truncateText($text, $length = 100) {
        if (strlen($text) <= $length) {
            return $text;
        }
        return substr($text, 0, $length) . '...';
    }

    protected function getStatusBadge($status) {
        $badges = [
            'draft' => 'secondary',
            'active' => 'success', 
            'completed' => 'primary',
            'cancelled' => 'danger'
        ];
        return $badges[$status] ?? 'secondary';
    }

    protected function getStatusText($status) {
        $texts = [
            'draft' => 'Чернетка',
            'active' => 'Активна',
            'completed' => 'Завершена', 
            'cancelled' => 'Скасована'
        ];
        return $texts[$status] ?? 'Невідомо';
    }

    protected function getVisibilityText($visibility) {
        return $visibility === 'public' ? 'Публічна' : 'Прихована';
    }

    protected function getRoleText($role) {
        $roles = [
            'admin' => 'Адміністратор',
            'organizer' => 'Організатор',
            'reviewer' => 'Рецензент',
            'user' => 'Користувач'
        ];
        return $roles[$role] ?? $role;
    }

    protected function formatRoles($roles) {
        $roleArray = explode(',', $roles);
        $formattedRoles = array_map([$this, 'getRoleText'], $roleArray);
        return implode(', ', $formattedRoles);
    }
}
?>