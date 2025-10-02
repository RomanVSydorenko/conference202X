<h5 class="text-center mb-4">Відновлення паролю</h5>

<div class="text-center mb-4">
    <i class="bi bi-key text-primary" style="font-size: 3rem;"></i>
</div>

<p class="text-center text-muted mb-4">
    Введіть ваш email і ми надішлемо посилання для скидання паролю
</p>

<form method="POST" action="<?= BASE_URL ?>forgot_password.php">
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email" required
                   placeholder="Введіть ваш email" value="<?= $_POST['email'] ?? '' ?>">
        </div>
    </div>
    
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-warning">
            <i class="bi bi-arrow-clockwise me-2"></i>Надіслати посилання
        </button>
    </div>
</form>

<div class="text-center">
    <p class="mb-0">
        Згадали пароль? 
        <a href="<?= BASE_URL ?>login.php" class="text-decoration-none">
            Увійти
        </a>
    </p>
</div>