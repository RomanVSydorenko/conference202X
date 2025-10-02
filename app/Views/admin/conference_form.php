<?php
$isEdit = $action === 'edit' && $conference;
$title = $isEdit ? 'Редагування конференції' : 'Додавання конференції';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar-<?= $isEdit ? 'gear' : 'plus' ?> me-2"></i><?= $title ?></h2>
    <a href="<?= BASE_URL ?>admin/conferences.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Назад до списку
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?= $title ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>admin/<?= $isEdit ? 'edit_conference.php' : 'create_conference.php' ?>" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                    <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= $conference['id'] ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="title" class="form-label">Назва конференції *</label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   value="<?= htmlspecialchars($conference['title'] ?? $_POST['title'] ?? '') ?>"
                                   placeholder="Повна назва конференції">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="organizer_email" class="form-label">Організатор (Email) *</label>
                            <select class="form-select" id="organizer_email" name="organizer_email" required>
                                <option value="">Оберіть організатора</option>
                                <?php foreach ($organizers as $organizer): ?>
                                <option value="<?= htmlspecialchars($organizer['email']) ?>"
                                        <?= ($conference['organizer_email'] ?? '') === $organizer['email'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($organizer['first_name'] . ' ' . $organizer['last_name']) ?> 
                                    (<?= htmlspecialchars($organizer['email']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Статус *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="draft" <?= ($conference['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>
                                    Чернетка
                                </option>
                                <option value="active" <?= ($conference['status'] ?? '') === 'active' ? 'selected' : '' ?>>
                                    Активна
                                </option>
                                <option value="completed" <?= ($conference['status'] ?? '') === 'completed' ? 'selected' : '' ?>>
                                    Завершена
                                </option>
                                <option value="cancelled" <?= ($conference['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>
                                    Скасована
                                </option>
                            </select>
                            <div class="form-text">Чернетка - конференція у розробці</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="visibility" class="form-label">Відображення *</label>
                            <select class="form-select" id="visibility" name="visibility" required>
                                <option value="hidden" <?= ($conference['visibility'] ?? 'hidden') === 'hidden' ? 'selected' : '' ?>>
                                    Прихована
                                </option>
                                <option value="public" <?= ($conference['visibility'] ?? '') === 'public' ? 'selected' : '' ?>>
                                    Публічна
                                </option>
                            </select>
                            <div class="form-text">Прихована за замовчуванням</div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Опис конференції</label>
                        <textarea class="form-control" id="description" name="description" rows="4"
                                  placeholder="Детальний опис конференції, тематика, цілі..."><?= htmlspecialchars($conference['description'] ?? $_POST['description'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="logo" class="form-label">Логотип конференції</label>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                            <div class="form-text">
                                Допустимі формати: JPG, PNG, GIF, WebP. Максимальний розмір: 5MB
                            </div>
                        </div>
                        
                        <?php if ($isEdit && !empty($conference['logo'])): ?>
                        <div class="col-md-6">
                            <label class="form-label">Поточний логотип</label>
                            <div class="d-flex align-items-center">
                                <img src="<?= BASE_URL ?>uploads/conferences/<?= htmlspecialchars($conference['logo']) ?>" 
                                     alt="Логотип" class="me-3" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                <div>
                                    <small class="text-muted d-block"><?= htmlspecialchars($conference['logo']) ?></small>
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="checkbox" id="remove_logo" name="remove_logo">
                                        <label class="form-check-label" for="remove_logo">
                                            <small class="text-danger">Видалити поточний логотип</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Дата початку</label>
                            <input type="datetime-local" class="form-control" id="start_date" name="start_date"
                                   value="<?= $conference['start_date'] ? date('Y-m-d\TH:i', strtotime($conference['start_date'])) : ($_POST['start_date'] ?? '') ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Дата закінчення</label>
                            <input type="datetime-local" class="form-control" id="end_date" name="end_date"
                                   value="<?= $conference['end_date'] ? date('Y-m-d\TH:i', strtotime($conference['end_date'])) : ($_POST['end_date'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="location" class="form-label">Місце проведення</label>
                            <input type="text" class="form-control" id="location" name="location"
                                   value="<?= htmlspecialchars($conference['location'] ?? $_POST['location'] ?? '') ?>"
                                   placeholder="Адреса, назва закладу або онлайн">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="max_participants" class="form-label">Макс. учасників</label>
                            <input type="number" class="form-control" id="max_participants" name="max_participants"
                                   value="<?= $conference['max_participants'] ?? $_POST['max_participants'] ?? '' ?>"
                                   placeholder="Без обмежень" min="1" max="10000">
                            <div class="form-text">Залиште пустим для необмеженої кількості</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title mb-3">
                                        <i class="bi bi-info-circle me-2"></i>Інформація про статуси
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <ul class="list-unstyled">
                                                <li><span class="badge bg-secondary me-2">Чернетка</span>Конференція у розробці</li>
                                                <li><span class="badge bg-success me-2">Активна</span>Відкрита для реєстрації</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="list-unstyled">
                                                <li><span class="badge bg-primary me-2">Завершена</span>Конференція відбулася</li>
                                                <li><span class="badge bg-danger me-2">Скасована</span>Конференція скасована</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-<?= $isEdit ? 'primary' : 'success' ?>">
                            <i class="bi bi-<?= $isEdit ? 'check-circle' : 'plus-circle' ?> me-2"></i>
                            <?= $isEdit ? 'Оновити' : 'Створити' ?> конференцію
                        </button>
                        
                        <a href="<?= BASE_URL ?>admin/conferences.php" class="btn btn-secondary">
                            Скасувати
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Validate dates
document.getElementById('end_date').addEventListener('change', function() {
    const startDate = document.getElementById('start_date').value;
    const endDate = this.value;
    
    if (startDate && endDate && new Date(endDate) <= new Date(startDate)) {
        this.setCustomValidity('Дата закінчення повинна бути пізніше дати початку');
    } else {
        this.setCustomValidity('');
    }
});

document.getElementById('start_date').addEventListener('change', function() {
    const endDate = document.getElementById('end_date');
    if (endDate.value) {
        endDate.dispatchEvent(new Event('change'));
    }
});
</script>