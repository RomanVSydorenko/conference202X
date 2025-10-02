<h5 class="text-center mb-4">Вхід до системи</h5>

<form method="POST" action="<?= BASE_URL ?>login.php">
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email" required
                   placeholder="Введіть ваш email" value="<?= $_POST['email'] ?? '' ?>">
        </div>
    </div>
    
    <div class="mb-3">
        <label for="password" class="form-label">Пароль</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" required
                   placeholder="Введіть ваш пароль">
        </div>
    </div>
    
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-box-arrow-in-right me-2"></i>Увійти
        </button>
    </div>
</form>

<div class="text-center">
    <p class="mb-2">
        <a href="<?= BASE_URL ?>forgot_password.php" class="text-decoration-none">
            Забули пароль?
        </a>
    </p>
    <p class="mb-0">
        Немає акаунту? 
        <a href="<?= BASE_URL ?>register.php" class="text-decoration-none">
            Зареєструватися
        </a>
    </p>
</div>

<!-- Demo credentials -->
<div class="mt-4 p-3 bg-light rounded">
    <h6 class="mb-2">Демо дані для входу:</h6>
    <small class="text-muted">
        <strong>Адміністратор:</strong><br>
        Email: admin@conference.com<br>
        Пароль: admin123<br><br>
        
        <strong>Організатор:</strong><br>
        Email: organizer@conference.com<br>
        Пароль: admin123
    </small>
</div>