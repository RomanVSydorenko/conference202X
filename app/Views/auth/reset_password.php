<h5 class="text-center mb-4">Встановлення нового паролю</h5>

<div class="text-center mb-4">
    <i class="bi bi-shield-lock text-success" style="font-size: 3rem;"></i>
</div>

<form method="POST" action="<?= BASE_URL ?>reset_password.php">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    
    <div class="mb-3">
        <label for="password" class="form-label">Новий пароль</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" required
                   placeholder="Мінімум 6 символів" minlength="6">
        </div>
    </div>
    
    <div class="mb-3">
        <label for="confirm_password" class="form-label">Підтвердження паролю</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required
                   placeholder="Повторіть новий пароль" minlength="6">
        </div>
    </div>
    
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle me-2"></i>Змінити пароль
        </button>
    </div>
</form>

<div class="text-center">
    <p class="mb-0">
        <a href="<?= BASE_URL ?>login.php" class="text-decoration-none">
            ← Повернутися до входу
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