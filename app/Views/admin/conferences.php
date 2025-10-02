<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar-check me-2"></i>Управління конференціями</h2>
    <a href="<?= BASE_URL ?>admin/conference_form.php" class="btn btn-success">
        <i class="bi bi-plus-circle me-2"></i>Додати конференцію
    </a>
</div>

<?php if (empty($conferences)): ?>
<div class="alert alert-info">
    <i class="bi bi-info-circle me-2"></i>
    Конференцій не знайдено.
</div>
<?php else: ?>

<!-- Conferences Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Список конференцій (<?= count($conferences) ?>)</h5>
        <div class="d-flex gap-2">
            <input type="text" class="form-control form-control-sm table-search" 
                   placeholder="Пошук..." data-target="#conferencesTable" style="width: 200px;">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="conferencesTable">
                <thead class="table-light">
                    <tr>
                        <th>Назва конференції</th>
                        <th>Організатор</th>
                        <th>Статус</th>
                        <th>Відображення</th>
                        <th>Дата створення</th>
                        <th width="200">Дії</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($conferences as $conference): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <?php if (!empty($conference['logo'])): ?>
                                    <img src="<?= BASE_URL ?>uploads/conferences/<?= htmlspecialchars($conference['logo']) ?>" 
                                         alt="Логотип конференції" 
                                         class="rounded me-3" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center me-3" 
                                         style="width: 50px; height: 50px;">
                                        <i class="bi bi-calendar3 text-muted fs-4"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="fw-semibold">
                                        <?= htmlspecialchars($conference['title']) ?>
                                    </div>
                                    <?php if ($conference['description']): ?>
                                    <small class="text-muted">
                                        <?= $this->truncateText($conference['description'], 60) ?>
                                    </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>
                                <div class="fw-semibold">
                                    <?= htmlspecialchars($conference['organizer_email']) ?>
                                </div>
                                <?php if ($conference['organizer_first_name']): ?>
                                <small class="text-muted">
                                    <?= htmlspecialchars($conference['organizer_first_name'] . ' ' . $conference['organizer_last_name']) ?>
                                </small>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-<?= $this->getStatusBadge($conference['status']) ?>">
                                <?= $this->getStatusText($conference['status']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $conference['visibility'] === 'public' ? 'success' : 'secondary' ?>">
                                <?= $this->getVisibilityText($conference['visibility']) ?>
                            </span>
                        </td>
                        <td>
                            <div>
                                <div><?= $this->formatDate($conference['created_at'], 'd.m.Y') ?></div>
                                <small class="text-muted"><?= $this->formatDate($conference['created_at'], 'H:i') ?></small>
                            </div>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-info" 
                                        onclick="showConferenceStats(<?= $conference['id'] ?>)" 
                                        title="Статистика">
                                    <i class="bi bi-bar-chart"></i>
                                </button>
                                
                                <a href="<?= BASE_URL ?>admin/conference_form.php?id=<?= $conference['id'] ?>" 
                                   class="btn btn-outline-primary" title="Редагувати">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                
                                <button type="button" class="btn btn-outline-danger" 
                                        onclick="confirmDelete(<?= $conference['id'] ?>, '<?= htmlspecialchars($conference['title']) ?>')"
                                        title="Видалити">
                                    <i class="bi bi-trash"></i>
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
                <p>Ви впевнені, що хочете видалити конференцію <strong id="conferenceName"></strong>?</p>
                <p class="text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Цю дію неможливо скасувати!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Скасувати</button>
                <form method="POST" action="<?= BASE_URL ?>admin/delete_conference.php" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                    <input type="hidden" name="id" id="deleteConferenceId">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Видалити
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Conference Statistics Modal -->
<div class="modal fade" id="statsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Статистика конференції</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="statsContent">
                <div class="text-center">
                    <div class="spinner-border" role="status"></div>
                    <p class="mt-2">Завантаження статистики...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(conferenceId, conferenceName) {
    document.getElementById('deleteConferenceId').value = conferenceId;
    document.getElementById('conferenceName').textContent = conferenceName;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function showConferenceStats(conferenceId) {
    const modal = new bootstrap.Modal(document.getElementById('statsModal'));
    modal.show();
    
    // В майбутньому тут буде AJAX запит для отримання статистики
    setTimeout(() => {
        document.getElementById('statsContent').innerHTML = `
            <div class="row text-center">
                <div class="col-md-3">
                    <h4 class="text-primary">0</h4>
                    <p class="mb-0">Учасників</p>
                </div>
                <div class="col-md-3">
                    <h4 class="text-success">0</h4>
                    <p class="mb-0">Доповідей</p>
                </div>
                <div class="col-md-3">
                    <h4 class="text-info">0</h4>
                    <p class="mb-0">Рецензій</p>
                </div>
                <div class="col-md-3">
                    <h4 class="text-warning">0</h4>
                    <p class="mb-0">Повідомлень</p>
                </div>
            </div>
            <hr>
            <p class="text-center text-muted">Детальна статистика буде доступна в наступній версії</p>
        `;
    }, 1000);
}
</script>