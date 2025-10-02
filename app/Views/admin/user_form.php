<?php
$isEdit = $action === 'edit' && $user;
$title = $isEdit ? 'Редагування користувача' : 'Додавання користувача';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-<?= $isEdit ? 'gear' : 'plus' ?> me-2"></i><?= $title ?></h2>
    <a href="<?= BASE_URL ?>admin/users.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Назад до списку
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?= $title ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>admin/<?= $isEdit ? 'edit_user.php' : 'create_user.php' ?>">
                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                    <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= $user['id'] ?>">
                    <?php endif; ?>
                    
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
                    </div>
                    
                    <div class="mb-3">
                        <label for="workplace" class="form-label">Організація *</label>
                        <input type="text" class="form-control" id="workplace" name="workplace" required
                               value="<?= htmlspecialchars($user['workplace'] ?? $_POST['workplace'] ?? '') ?>"
                               placeholder="Назва організації або установи">
                    </div>
                    
                    <?php if (!$isEdit): ?>
                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль *</label>
                        <input type="password" class="form-control" id="password" name="password" required
                               minlength="6" placeholder="Мінімум 6 символів">
                        <div class="form-text">Пароль повинен містити мінімум 6 символів</div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Ролі користувача *</label>
                        <?php
                        $userRoles = $isEdit ? explode(',', $user['roles']) : ['user'];
                        $availableRoles = [
                            'user' => 'Користувач',
                            'organizer' => 'Організатор',
                            'reviewer' => 'Рецензент',
                            'admin' => 'Адміністратор'
                        ];
                        ?>
                        
                        <div class="row">
                            <?php foreach ($availableRoles as $role => $roleText): ?>
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           id="role_<?= $role ?>" name="roles[]" value="<?= $role ?>"
                                           <?= in_array($role, $userRoles) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="role_<?= $role ?>">
                                        <?= $roleText ?>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="form-text">Користувач повинен мати хоча б одну роль</div>
                    </div>
                    
                    <?php if ($isEdit): ?>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="reset_password" name="reset_password">
                            <label class="form-check-label" for="reset_password">
                                <i class="bi bi-arrow-clockwise me-1"></i>Скинути пароль
                            </label>
                        </div>
                        <div class="form-text">
                            При скиданні буде згенерований новий пароль і показаний після збереження
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-<?= $isEdit ? 'primary' : 'success' ?>">
                            <i class="bi bi-<?= $isEdit ? 'check-circle' : 'plus-circle' ?> me-2"></i>
                            <?= $isEdit ? 'Оновити' : 'Створити' ?> користувача
                        </button>
                        
                        <a href="<?= BASE_URL ?>admin/users.php" class="btn btn-secondary">
                            Скасувати
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Ensure at least one role is selected
document.querySelector('form').addEventListener('submit', function(e) {
    const roleCheckboxes = document.querySelectorAll('input[name="roles[]"]');
    const checkedRoles = Array.from(roleCheckboxes).filter(cb => cb.checked);
    
    if (checkedRoles.length === 0) {
        e.preventDefault();
        alert('Користувач повинен мати хоча б одну роль');
        return false;
    }
});
</script>