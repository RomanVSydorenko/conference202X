<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-gear me-2"></i>Панель організатора</h2>
    <a href="<?= BASE_URL ?>organizer/conference_form.php" class="btn btn-success">
        <i class="bi bi-plus-circle me-2"></i>Створити конференцію
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= count($conferences) ?></h4>
                        <p class="mb-0">Всього конференцій</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar3 fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= count(array_filter($conferences, function($c) { return $c['status'] === 'active'; })) ?></h4>
                        <p class="mb-0">Активні</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-play-circle fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= count(array_filter($conferences, function($c) { return $c['status'] === 'draft'; })) ?></h4>
                        <p class="mb-0">Чернетки</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-pencil-square fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= count(array_filter($conferences, function($c) { return $c['visibility'] === 'public'; })) ?></h4>
                        <p class="mb-0">Публічні</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-eye fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (empty($conferences)): ?>
<div class="alert alert-info text-center">
    <i class="bi bi-info-circle fs-1 mb-3 d-block"></i>
    <h4>Поки що немає конференцій</h4>
    <p class="mb-3">Створіть свою першу конференцію, щоб почати роботу.</p>
    <a href="<?= BASE_URL ?>organizer/conference_form.php" class="btn btn-success">
        <i class="bi bi-plus-circle me-2"></i>Створити конференцію
    </a>
</div>
<?php else: ?>

<!-- Conferences List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Мої конференції (<?= count($conferences) ?>)</h5>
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
                        <th width="60">Логотип</th>
                        <th>Назва конференції</th>
                        <th>Статус</th>
                        <th>Видимість</th>
                        <th>Дати</th>
                        <th>Дедлайн подачі</th>
                        <th width="220">Дії</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($conferences as $conference): ?>
                    <tr>
                        <td>
                            <?php if (!empty($conference['logo'])): ?>
                                <img src="<?= BASE_URL ?>uploads/conferences/<?= htmlspecialchars($conference['logo']) ?>" 
                                     alt="Логотип" 
                                     class="rounded" 
                                     style="width: 50px; height: 50px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light border rounded d-flex align-items-center justify-content-center" 
                                     style="width: 50px; height: 50px;">
                                    <i class="bi bi-calendar3 text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        
                        <td>
                            <div>
                                <strong><?= htmlspecialchars($conference['title']) ?></strong>
                                <?php if (!empty($conference['location'])): ?>
                                    <br><small class="text-muted">
                                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($conference['location']) ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </td>
                        
                        <td>
                            <?php
                            $statusColors = [
                                'draft' => 'secondary',
                                'active' => 'success', 
                                'completed' => 'primary',
                                'cancelled' => 'danger'
                            ];
                            $statusTexts = [
                                'draft' => 'Чернетка',
                                'active' => 'Активна',
                                'completed' => 'Завершена',
                                'cancelled' => 'Скасована'
                            ];
                            ?>
                            <span class="badge bg-<?= $statusColors[$conference['status']] ?>">
                                <?= $statusTexts[$conference['status']] ?>
                            </span>
                        </td>
                        
                        <td>
                            <span class="badge bg-<?= $conference['visibility'] === 'public' ? 'info' : 'secondary' ?>">
                                <?= $conference['visibility'] === 'public' ? 'Публічна' : 'Прихована' ?>
                            </span>
                        </td>
                        
                        <td>
                            <?php if ($conference['start_date']): ?>
                                <small>
                                    <strong>Початок:</strong><br>
                                    <?= date('d.m.Y H:i', strtotime($conference['start_date'])) ?>
                                </small>
                                <?php if ($conference['end_date']): ?>
                                    <br><small>
                                        <strong>Кінець:</strong><br>
                                        <?= date('d.m.Y H:i', strtotime($conference['end_date'])) ?>
                                    </small>
                                <?php endif; ?>
                            <?php else: ?>
                                <small class="text-muted">Не вказано</small>
                            <?php endif; ?>
                        </td>
                        
                        <td>
                            <?php if ($conference['submission_deadline']): ?>
                                <?php 
                                $deadline = strtotime($conference['submission_deadline']);
                                $now = time();
                                $isOverdue = $deadline < $now;
                                ?>
                                <small class="<?= $isOverdue ? 'text-danger' : 'text-info' ?>">
                                    <i class="bi bi-<?= $isOverdue ? 'exclamation-triangle' : 'clock' ?> me-1"></i>
                                    <?= date('d.m.Y H:i', $deadline) ?>
                                </small>
                            <?php else: ?>
                                <small class="text-muted">Не вказано</small>
                            <?php endif; ?>
                        </td>
                        
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="<?= BASE_URL ?>organizer/conference_form.php?id=<?= $conference['id'] ?>" 
                                   class="btn btn-outline-primary" title="Редагувати">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                
                                <button type="button" class="btn btn-outline-info" 
                                        onclick="showConferenceDetails(<?= $conference['id'] ?>)" title="Деталі">
                                    <i class="bi bi-eye"></i>
                                </button>
                                
                                <?php if ($conference['status'] === 'draft'): ?>
                                    <button type="button" class="btn btn-outline-success" 
                                            onclick="changeStatus(<?= $conference['id'] ?>, 'active')" title="Активувати">
                                        <i class="bi bi-play"></i>
                                    </button>
                                <?php endif; ?>
                                
                                <button type="button" class="btn btn-outline-danger" 
                                        onclick="deleteConference(<?= $conference['id'] ?>)" title="Видалити">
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

<script>
function changeStatus(id, status) {
    if (confirm('Ви впевнені, що хочете змінити статус конференції?')) {
        fetch('<?= BASE_URL ?>organizer/change_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}&status=${status}&csrf_token=<?= $auth->generateCsrfToken() ?>`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Помилка: ' + data.message);
            }
        });
    }
}

function deleteConference(id) {
    if (confirm('Ви впевнені, що хочете видалити цю конференцію? Цю дію не можна буде скасувати.')) {
        fetch('<?= BASE_URL ?>organizer/delete_conference.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}&csrf_token=<?= $auth->generateCsrfToken() ?>`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Помилка: ' + data.message);
            }
        });
    }
}

function showConferenceDetails(id) {
    // TODO: Implement modal with conference details
    window.open('<?= BASE_URL ?>organizer/conference_details.php?id=' + id, '_blank');
}
</script>