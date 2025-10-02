<h5 class="text-center mb-4">Реєстрація нового користувача</h5>

<form method="POST" action="<?= BASE_URL ?>register.php">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="first_name" class="form-label">Ім'я *</label>
            <input type="text" class="form-control" id="first_name" name="first_name" required
                   placeholder="Ваше ім'я" value="<?= $_POST['first_name'] ?? '' ?>">
        </div>
        
        <div class="col-md-6 mb-3">
            <label for="last_name" class="form-label">Прізвище *</label>
            <input type="text" class="form-control" id="last_name" name="last_name" required
                   placeholder="Ваше прізвище" value="<?= $_POST['last_name'] ?? '' ?>">
        </div>
    </div>
    
    <div class="mb-3">
        <label for="email" class="form-label">Email *</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email" required
                   placeholder="your.email@example.com" value="<?= $_POST['email'] ?? '' ?>">
        </div>
    </div>
    
    <div class="mb-3">
        <label for="workplace" class="form-label">Місце праці *</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-building"></i></span>
            <input type="text" class="form-control" id="workplace" name="workplace" required
                   placeholder="Назва організації" value="<?= $_POST['workplace'] ?? '' ?>">
        </div>
    </div>
    
    <div class="mb-3">
        <label for="password" class="form-label">Пароль *</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" required
                   placeholder="Мінімум 6 символів" minlength="6">
        </div>
        <div class="form-text">Пароль повинен містити мінімум 6 символів</div>
    </div>
    
    <div class="mb-3">
        <label for="confirm_password" class="form-label">Підтвердження паролю *</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required
                   placeholder="Повторіть пароль" minlength="6">
        </div>
    </div>
    
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-success">
            <i class="bi bi-person-plus me-2"></i>Зареєструватися
        </button>
    </div>
</form>

<div class="text-center">
    <p class="mb-0">
        Вже маєте акаунт? 
        <a href="<?= BASE_URL ?>login.php" class="text-decoration-none">
            Увійти
        </a>
    </p>
</div>

<script>
document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (password !== confirmPassword) {
        this.setCustomValidity('Паролі не співпадають');
    } else {
        this.setCustomValidity('');
    }
});
</script>