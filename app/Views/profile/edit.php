<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i>Редагування профілю
                </h4>
                <a href="<?= BASE_URL ?>profile.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Назад до профілю
                </a>
            </div>
            
            <div class="card-body">
                <!-- Photo Preview -->
                <div class="text-center mb-4">
                    <?php if (!empty($user['photo'])): ?>
                        <img src="<?= BASE_URL ?>uploads/profiles/<?= htmlspecialchars($user['photo']) ?>" 
                             alt="Фото профілю" 
                             class="rounded-circle" 
                             style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #dee2e6;">
                    <?php else: ?>
                        <?php
                        // UTF-8 безпечна генерація ініціалів
                        $firstName = mb_substr($user['first_name'], 0, 1, 'UTF-8');
                        $lastName = mb_substr($user['last_name'], 0, 1, 'UTF-8'); 
                        $initials = mb_strtoupper($firstName . $lastName, 'UTF-8');
                        $colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E9', '#F8C471', '#82E0AA', '#F1948A', '#D7BDE2', '#A3E4D7', '#F9E79F', '#FADBD8', '#AED6F1', '#ABEBC6'];
                        $hash = 0;
                        for ($i = 0; $i < mb_strlen($initials, 'UTF-8'); $i++) { 
                            $char = mb_substr($initials, $i, 1, 'UTF-8');
                            if (function_exists('mb_ord')) {
                                $hash += mb_ord($char);
                            } else {
                                $utf32 = mb_convert_encoding($char, 'UTF-32BE', 'UTF-8');
                                $hash += unpack('N', $utf32)[1];
                            }
                        }
                        $bgColor = $colors[$hash % count($colors)];
                        ?>
                        <div class="avatar text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                             style="width: 100px; height: 100px; font-size: 2rem; background-color: <?= $bgColor ?>;">
                            <?= $initials ?>
                        </div>
                    <?php endif; ?>
                    <div class="mt-2">
                        <a href="<?= BASE_URL ?>profile.php" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-camera me-1"></i>Змінити фото
                        </a>
                    </div>
                </div>
                
                <form method="POST" action="<?= BASE_URL ?>profile_edit.php">
                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">Ім'я *</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required
                                   value="<?= htmlspecialchars($user['first_name'] ?? $_POST['first_name'] ?? '') ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Прізвище *</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required
                                   value="<?= htmlspecialchars($user['last_name'] ?? $_POST['last_name'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" required
                               value="<?= htmlspecialchars($user['email'] ?? $_POST['email'] ?? '') ?>">
                        <div class="form-text">Email використовується для входу в систему</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="workplace" class="form-label">Організація *</label>
                        <input type="text" class="form-control" id="workplace" name="workplace" required
                               value="<?= htmlspecialchars($user['workplace'] ?? $_POST['workplace'] ?? '') ?>"
                               placeholder="Назва організації або установи">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Поточні ролі</label>
                        <?php
                        $userRoles = explode(',', $user['roles']);
                        $roleNames = [
                            'admin' => 'Адміністратор',
                            'organizer' => 'Організатор', 
                            'reviewer' => 'Рецензент',
                            'user' => 'Користувач'
                        ];
                        ?>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($userRoles as $role): ?>
                                <?php if (isset($roleNames[$role])): ?>
                                    <span class="badge bg-<?= $role === 'admin' ? 'danger' : ($role === 'organizer' ? 'warning' : ($role === 'reviewer' ? 'info' : 'secondary')) ?> fs-6">
                                        <?= $roleNames[$role] ?>
                                    </span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            Ролі можна змінити тільки через адміністратора системи
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Важливо:</strong> Зміна email може вплинути на вхід в систему. 
                        Переконайтеся, що ви пам'ятаєте новий email для наступного входу.
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Зберегти зміни
                        </button>
                        
                        <a href="<?= BASE_URL ?>profile.php" class="btn btn-secondary">
                            Скасувати
                        </a>
                        
                        <a href="<?= BASE_URL ?>change_password.php" class="btn btn-outline-warning ms-auto">
                            <i class="bi bi-lock me-2"></i>Змінити пароль
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>