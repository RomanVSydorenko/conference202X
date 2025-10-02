<?php
class BaseController {
    protected $auth;
    protected $userModel;
    protected $conferenceModel;

    protected function getUserAvatar($user, $size = 40) {
        if (!empty($user['photo'])) {
            return '<img src="' . BASE_URL . 'uploads/profiles/' . htmlspecialchars($user['photo']) . '" 
                         alt="Фото профілю" 
                         class="rounded-circle" 
                         style="width: ' . $size . 'px; height: ' . $size . 'px; object-fit: cover;">';
        } else {
            // Використовуємо mb_substr для правильної роботи з UTF-8 (кирилиця, латинка тощо)
            $initials = mb_strtoupper(
                mb_substr($user['first_name'], 0, 1, 'UTF-8') . 
                mb_substr($user['last_name'], 0, 1, 'UTF-8'), 
                'UTF-8'
            );
            $bgColor = $this->getAvatarColor($initials);
            return '<div class="avatar text-white rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: ' . $size . 'px; height: ' . $size . 'px; background-color: ' . $bgColor . '; font-size: ' . ($size * 0.4) . 'px;">' .
                   $initials .
                   '</div>';
        }
    }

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
    
    protected function getAvatarColor($initials) {
        // Массив приємних кольорів для аватарів
        $colors = [
            '#FF6B6B', // Червоно-рожевий
            '#4ECDC4', // М'ятний
            '#45B7D1', // Синій
            '#96CEB4', // Зелений
            '#FFEAA7', // Жовтий
            '#DDA0DD', // Сливовий
            '#98D8C8', // Аквамариновий
            '#F7DC6F', // Золотистий
            '#BB8FCE', // Лавандовий
            '#85C1E9', // Блакитний
            '#F8C471', // Персиковий
            '#82E0AA', // Світло-зелений
            '#F1948A', // Коралловий
            '#85C1E9', // Небесний
            '#D7BDE2', // Фіолетовий
            '#A3E4D7', // Ментоловий
            '#F9E79F', // Лимонний
            '#FADBD8', // Рожевий
            '#AED6F1', // Світло-синій
            '#ABEBC6'  // М'ятно-зелений
        ];
        
        // Генеруємо індекс на основі перших літер (підтримка UTF-8)
        $hash = 0;
        for ($i = 0; $i < mb_strlen($initials, 'UTF-8'); $i++) {
            $char = mb_substr($initials, $i, 1, 'UTF-8');
            // Використовуємо mb_ord якщо є, інакше конвертуємо в UTF-32BE
            if (function_exists('mb_ord')) {
                $hash += mb_ord($char);
            } else {
                // Fallback: конвертуємо в UTF-32BE і беремо останні 4 байти
                $utf32 = mb_convert_encoding($char, 'UTF-32BE', 'UTF-8');
                $codepoint = unpack('N', $utf32)[1];
                $hash += $codepoint;
            }
        }
        
        return $colors[$hash % count($colors)];
    }
    
    protected function getConferenceLogo($conference, $size = 50) {
        if (!empty($conference['logo'])) {
            return '<img src="' . BASE_URL . 'uploads/conferences/' . htmlspecialchars($conference['logo']) . '" 
                         alt="Логотип конференції" 
                         class="rounded" 
                         style="width: ' . $size . 'px; height: ' . $size . 'px; object-fit: cover;">';
        } else {
            return '<div class="bg-light border rounded d-flex align-items-center justify-content-center" 
                         style="width: ' . $size . 'px; height: ' . $size . 'px;">
                        <i class="bi bi-calendar3 text-muted" style="font-size: ' . ($size * 0.6) . 'px;"></i>
                    </div>';
        }
    }
}
?>