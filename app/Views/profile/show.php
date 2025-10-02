<?php
$userRoles = explode(',', $user['roles']);
$roleNames = [
    'admin' => 'Адміністратор',
    'organizer' => 'Організатор', 
    'reviewer' => 'Рецензент',
    'user' => 'Користувач'
];
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-person-circle me-2"></i>Мій профіль
                </h4>
                <div>
                    <a href="<?= BASE_URL ?>profile_edit.php" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>Редагувати
                    </a>
                    <a href="<?= BASE_URL ?>change_password.php" class="btn btn-outline-secondary">
                        <i class="bi bi-lock me-2"></i>Змінити пароль
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-4">
                        <?php if (!empty($user['photo'])): ?>
                            <div class="position-relative d-inline-block">
                                <img src="<?= BASE_URL ?>uploads/profiles/<?= htmlspecialchars($user['photo']) ?>" 
                                     alt="Фото профілю" 
                                     class="rounded-circle mx-auto d-block" 
                                     style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #dee2e6;">
                            </div>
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
                                 style="width: 120px; height: 120px; font-size: 2.5rem; background-color: <?= $bgColor ?>;">
                                <?= $initials ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Photo upload form -->
                        <div class="mt-2">
                            <form method="POST" action="<?= BASE_URL ?>upload_photo.php" enctype="multipart/form-data" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                                <input type="file" id="photo" name="photo" accept="image/*" style="display: none;" 
                                       onchange="if(this.files[0]) this.form.submit();">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('photo').click();">
                                    <i class="bi bi-camera me-1"></i><?= !empty($user['photo']) ? 'Змінити фото' : 'Додати фото' ?>
                                </button>
                            </form>
                            
                            <?php if (!empty($user['photo'])): ?>
                                <form method="POST" action="<?= BASE_URL ?>delete_photo.php" class="d-inline ms-1">
                                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Ви впевнені, що хочете видалити фото?')">
                                        <i class="bi bi-trash me-1"></i>Видалити
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                        
                        <h5 class="mt-3 mb-1"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h5>
                        <p class="text-muted mb-0"><?= htmlspecialchars($user['email']) ?></p>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <label class="form-label fw-semibold">Ім'я:</label>
                            </div>
                            <div class="col-sm-8">
                                <p class="mb-0"><?= htmlspecialchars($user['first_name']) ?></p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <label class="form-label fw-semibold">Прізвище:</label>
                            </div>
                            <div class="col-sm-8">
                                <p class="mb-0"><?= htmlspecialchars($user['last_name']) ?></p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <label class="form-label fw-semibold">Email:</label>
                            </div>
                            <div class="col-sm-8">
                                <p class="mb-0"><?= htmlspecialchars($user['email']) ?></p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <label class="form-label fw-semibold">Організація:</label>
                            </div>
                            <div class="col-sm-8">
                                <p class="mb-0"><?= htmlspecialchars($user['workplace']) ?></p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <label class="form-label fw-semibold">Ролі:</label>
                            </div>
                            <div class="col-sm-8">
                                <div>
                                    <?php foreach ($userRoles as $role): ?>
                                        <?php if (isset($roleNames[$role])): ?>
                                            <span class="badge bg-<?= $role === 'admin' ? 'danger' : ($role === 'organizer' ? 'warning' : ($role === 'reviewer' ? 'info' : 'secondary')) ?> me-1">
                                                <?= $roleNames[$role] ?>
                                            </span>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <label class="form-label fw-semibold">Дата реєстрації:</label>
                            </div>
                            <div class="col-sm-8">
                                <p class="mb-0"><?= date('d.m.Y H:i', strtotime($user['created_at'])) ?></p>
                            </div>
                        </div>
                        
                        <?php if ($user['updated_at']): ?>
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <label class="form-label fw-semibold">Останнє оновлення:</label>
                            </div>
                            <div class="col-sm-8">
                                <p class="mb-0"><?= date('d.m.Y H:i', strtotime($user['updated_at'])) ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bi bi-calendar-event me-2"></i>Мої конференції
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Функціональність в розробці</p>
                        <div class="d-grid">
                            <button class="btn btn-outline-primary" disabled>
                                <i class="bi bi-plus me-2"></i>Подати заявку
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="bi bi-file-text me-2"></i>Мої статті
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Функціональність в розробці</p>
                        <div class="d-grid">
                            <button class="btn btn-outline-success" disabled>
                                <i class="bi bi-upload me-2"></i>Завантажити статтю
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>