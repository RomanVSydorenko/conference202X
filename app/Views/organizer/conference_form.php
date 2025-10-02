<?php
$isEdit = $action === 'edit' && $conference;
$title = $isEdit ? 'Редагування конференції' : 'Створення конференції';

// Debug information (remove in production)
if (isset($_GET['debug'])) {
    echo "<div class='alert alert-info'>";
    echo "<h5>Debug Info:</h5>";
    echo "<p><strong>Action:</strong> " . ($action ?? 'undefined') . "</p>";
    echo "<p><strong>Conference exists:</strong> " . ($conference ? 'Yes' : 'No') . "</p>";
    echo "<p><strong>isEdit:</strong> " . ($isEdit ? 'Yes' : 'No') . "</p>";
    if ($conference) {
        echo "<pre>" . print_r($conference, true) . "</pre>";
    }
    echo "</div>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar-<?= $isEdit ? 'gear' : 'plus' ?> me-2"></i><?= $title ?></h2>
    <a href="<?= BASE_URL ?>organizer_dashboard.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Назад до панелі
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?= $title ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>organizer/<?= $isEdit ? 'update_conference.php' : 'create_conference.php' ?>" 
                      enctype="multipart/form-data" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                    <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= $conference['id'] ?>">
                    <?php endif; ?>
                    
                    <!-- Basic Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-info-circle me-2"></i>Основна інформація
                            </h6>
                        </div>
                        
                        <div class="col-md-8 mb-3">
                            <label for="title" class="form-label">Назва конференції *</label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   value="<?= htmlspecialchars($conference['title'] ?? '') ?>"
                                   placeholder="Повна назва конференції">
                            <div class="invalid-feedback">Будь ласка, введіть назву конференції</div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="location" class="form-label">Місце проведення</label>
                            <input type="text" class="form-control" id="location" name="location"
                                   value="<?= htmlspecialchars($conference['location'] ?? '') ?>"
                                   placeholder="Місто, адреса">
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Статус *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="draft" <?= ($conference['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>
                                    Чернетка
                                </option>
                                <option value="active" <?= ($conference['status'] ?? '') === 'active' ? 'selected' : '' ?>>
                                    Активна
                                </option>
                                <?php if ($isEdit): ?>
                                <option value="completed" <?= $conference['status'] === 'completed' ? 'selected' : '' ?>>
                                    Завершена
                                </option>
                                <option value="cancelled" <?= $conference['status'] === 'cancelled' ? 'selected' : '' ?>>
                                    Скасована
                                </option>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="visibility" class="form-label">Видимість *</label>
                            <select class="form-select" id="visibility" name="visibility" required>
                                <option value="hidden" <?= ($conference['visibility'] ?? 'hidden') === 'hidden' ? 'selected' : '' ?>>
                                    Прихована
                                </option>
                                <option value="public" <?= ($conference['visibility'] ?? '') === 'public' ? 'selected' : '' ?>>
                                    Публічна
                                </option>
                            </select>
                            <div class="form-text">Публічні конференції відображаються в загальному списку</div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="description" class="form-label">Опис конференції</label>
                        <textarea class="form-control" id="description" name="description" rows="4"
                                  placeholder="Детальний опис конференції, тематика, цілі..."><?= htmlspecialchars($conference['description'] ?? '') ?></textarea>
                    </div>
                    
                    <!-- Logo Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-image me-2"></i>Логотип конференції
                            </h6>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="text-center">
                                <?php if (!empty($conference['logo'])): ?>
                                    <div class="mb-3">
                                        <img src="<?= BASE_URL ?>uploads/conferences/<?= htmlspecialchars($conference['logo']) ?>" 
                                             alt="Поточний логотип" 
                                             class="img-fluid rounded border" 
                                             style="max-width: 200px; max-height: 200px; object-fit: contain;">
                                        <div class="mt-2">
                                            <small class="text-muted">Поточний логотип</small>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="bg-light border border-dashed rounded d-flex align-items-center justify-content-center mb-3" 
                                         style="width: 200px; height: 200px; margin: 0 auto;">
                                        <div class="text-center text-muted">
                                            <i class="bi bi-image fs-1 mb-2 d-block"></i>
                                            <small>Немає логотипу</small>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="<?= BASE_URL ?>organizer/upload_logo.php" 
                                      enctype="multipart/form-data" class="d-inline" id="logoUploadForm">
                                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                                    <input type="hidden" name="conference_id" value="<?= $conference['id'] ?? '' ?>">
                                    <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/gif,image/webp" 
                                           style="display: none;">
                                    <button type="button" class="btn btn-outline-primary btn-sm" 
                                            onclick="document.getElementById('logo').click();">
                                        <i class="bi bi-upload me-1"></i><?= !empty($conference['logo']) ? 'Змінити логотип' : 'Завантажити логотип' ?>
                                    </button>
                                </form>
                                
                                <?php if (!empty($conference['logo'])): ?>
                                    <form method="POST" action="<?= BASE_URL ?>organizer/delete_logo.php" class="d-inline ms-1">
                                        <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                                        <input type="hidden" name="conference_id" value="<?= $conference['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                onclick="return confirm('Видалити логотип?')">
                                            <i class="bi bi-trash me-1"></i>Видалити
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Рекомендації для логотипу:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Формати: JPEG, PNG, GIF, WebP</li>
                                    <li>Максимальний розмір: 5MB</li>
                                    <li>Рекомендований розмір: 300x300px або більше</li>
                                    <li>Квадратний формат для кращого відображення</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dates Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-calendar-event me-2"></i>Дати та терміни
                            </h6>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Дата та час початку</label>
                            <input type="datetime-local" class="form-control" id="start_date" name="start_date"
                                   value="<?= !empty($conference['start_date']) ? date('Y-m-d\TH:i', strtotime($conference['start_date'])) : '' ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Дата та час завершення</label>
                            <input type="datetime-local" class="form-control" id="end_date" name="end_date"
                                   value="<?= !empty($conference['end_date']) ? date('Y-m-d\TH:i', strtotime($conference['end_date'])) : '' ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="submission_deadline" class="form-label">
                                <i class="bi bi-clock me-1"></i>Дедлайн подачі матеріалів
                            </label>
                            <input type="datetime-local" class="form-control" id="submission_deadline" name="submission_deadline"
                                   value="<?= !empty($conference['submission_deadline']) ? date('Y-m-d\TH:i', strtotime($conference['submission_deadline'])) : '' ?>">
                            <div class="form-text">До якого часу приймаються заявки та матеріали</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="max_participants" class="form-label">Максимальна кількість учасників</label>
                            <input type="number" class="form-control" id="max_participants" name="max_participants" 
                                   value="<?= $conference['max_participants'] ?? '' ?>" min="1"
                                   placeholder="Залишити порожнім для необмеженої кількості">
                        </div>
                    </div>
                    
                    <!-- Submit Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="<?= BASE_URL ?>organizer_dashboard.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-2"></i>Скасувати
                                </a>
                                <div>
                                    <button type="submit" name="action" value="save_draft" class="btn btn-outline-primary me-2">
                                        <i class="bi bi-save me-2"></i>Зберегти як чернетку
                                    </button>
                                    <button type="submit" name="action" value="save_active" class="btn btn-success">
                                        <i class="bi bi-check-circle me-2"></i><?= $isEdit ? 'Зберегти зміни' : 'Створити та активувати' ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Enable Bootstrap validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Date validation
document.getElementById('start_date').addEventListener('change', function() {
    const startDate = new Date(this.value);
    const endDateInput = document.getElementById('end_date');
    const submissionDeadlineInput = document.getElementById('submission_deadline');
    
    if (endDateInput.value) {
        const endDate = new Date(endDateInput.value);
        if (endDate < startDate) {
            endDateInput.value = '';
        }
    }
    
    // Set minimum end date
    endDateInput.min = this.value;
    
    // Set maximum submission deadline
    if (submissionDeadlineInput.value) {
        const submissionDate = new Date(submissionDeadlineInput.value);
        if (submissionDate > startDate) {
            submissionDeadlineInput.value = '';
        }
    }
    submissionDeadlineInput.max = this.value;
});

document.getElementById('submission_deadline').addEventListener('change', function() {
    const startDateInput = document.getElementById('start_date');
    if (startDateInput.value) {
        const startDate = new Date(startDateInput.value);
        const submissionDate = new Date(this.value);
        
        if (submissionDate > startDate) {
            alert('Дедлайн подачі матеріалів не може бути пізніше дати початку конференції');
            this.value = '';
        }
    }
});
</script>