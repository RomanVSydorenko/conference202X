<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-lock me-2"></i>Зміна пароля
                </h4>
                <a href="<?= BASE_URL ?>profile.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Назад до профілю
                </a>
            </div>
            
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>change_password.php" id="changePasswordForm">
                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Поточний пароль *</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Новий пароль *</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Пароль повинен містити мінімум 6 символів</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Підтвердження нового пароля *</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirm_password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback" id="password-mismatch">
                            Підтвердження пароля не співпадає
                        </div>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Увага:</strong> Після зміни пароля ви будете залишатися в системі, 
                        але для наступного входу потрібно буде використовувати новий пароль.
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-lock me-2"></i>Змінити пароль
                        </button>
                        
                        <a href="<?= BASE_URL ?>profile.php" class="btn btn-secondary">
                            Скасувати
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId, button) {
    const field = document.getElementById(fieldId);
    const icon = button.querySelector('i');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// Validate password confirmation
document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const confirmField = document.getElementById('confirm_password');
    
    if (newPassword !== confirmPassword) {
        e.preventDefault();
        confirmField.classList.add('is-invalid');
        document.getElementById('password-mismatch').style.display = 'block';
        return false;
    } else {
        confirmField.classList.remove('is-invalid');
        document.getElementById('password-mismatch').style.display = 'none';
    }
});

// Real-time password confirmation validation
document.getElementById('confirm_password').addEventListener('input', function() {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = this.value;
    
    if (confirmPassword && newPassword !== confirmPassword) {
        this.classList.add('is-invalid');
        document.getElementById('password-mismatch').style.display = 'block';
    } else {
        this.classList.remove('is-invalid');
        document.getElementById('password-mismatch').style.display = 'none';
    }
});
</script>