<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people me-2"></i>Управління користувачами</h2>
    <a href="<?= BASE_URL ?>admin/user_form.php" class="btn btn-success">
        <i class="bi bi-plus-circle me-2"></i>Додати користувача
    </a>
</div>

<?php if (empty($users)): ?>
<div class="alert alert-info">
    <i class="bi bi-info-circle me-2"></i>
    Користувачів не знайдено.
</div>
<?php else: ?>

<!-- Users Table -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Список користувачів (<?= count($users) ?>)</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Користувач</th>
                        <th>Email</th>
                        <th>Організація</th>
                        <th>Ролі</th>
                        <th>Статус</th>
                        <th>Дата реєстрації</th>
                        <th width="200">Дії</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                     style="width: 40px; height: 40px;">
                                    <?= strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="fw-semibold">
                                        <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['workplace']) ?></td>
                        <td>
                            <?php 
                            $roles = explode(',', $user['roles']);
                            foreach ($roles as $role): 
                            ?>
                            <span class="badge bg-<?= $role === 'admin' ? 'danger' : ($role === 'organizer' ? 'warning' : 'primary') ?> me-1">
                                <?= $this->getRoleText($role) ?>
                            </span>
                            <?php endforeach; ?>
                        </td>
                        <td>
                            <?php if ($user['is_active']): ?>
                            <span class="badge bg-success">Активний</span>
                            <?php else: ?>
                            <span class="badge bg-secondary">Заблокований</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $this->formatDate($user['created_at'], 'd.m.Y') ?></td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="<?= BASE_URL ?>admin/edit_user.php?id=<?= $user['id'] ?>" 
                                   class="btn btn-outline-primary" title="Редагувати">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                
                                <?php if ($user['id'] != $auth->getCurrentUserId()): ?>
                                <button type="button" class="btn btn-outline-danger" 
                                        onclick="confirmDelete(<?= $user['id'] ?>, '<?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>')"
                                        title="Видалити">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <?php endif; ?>
                                
                                <button type="button" class="btn btn-outline-info" 
                                        onclick="showUserStats(<?= $user['id'] ?>)" title="Статистика">
                                    <i class="bi bi-bar-chart"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php endif; ?>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Підтвердження видалення</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Ви впевнені, що хочете видалити користувача <strong id="userName"></strong>?</p>
                <p class="text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Цю дію неможливо скасувати!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Скасувати</button>
                <form method="POST" action="<?= BASE_URL ?>admin/delete_user.php" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                    <input type="hidden" name="id" id="deleteUserId">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Видалити
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(userId, userName) {
    document.getElementById('deleteUserId').value = userId;
    document.getElementById('userName').textContent = userName;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function showUserStats(userId) {
    // TODO: Implement user statistics
    alert('Статистика користувача буде доступна в наступній версії');
}
</script>