<?php
$isEdit = $action === 'edit' && $conference;
$title = $isEdit ? 'Редагування конференції' : 'Додавання конференції';

// Debug information (remove in production)
if (isset($_GET['debug'])) {
    echo "<div class='alert alert-info'>";
    echo "<h5>Debug Info (Admin):</h5>";
    echo "<p><strong>Action:</strong> " . ($action ?? 'undefined') . "</p>";
    echo "<p><strong>Conference exists:</strong> " . ($conference ? 'Yes' : 'No') . "</p>";
    echo "<p><strong>isEdit:</strong> " . ($isEdit ? 'Yes' : 'No') . "</p>";
    if ($conference) {
        echo "<p><strong>Conference ID:</strong> " . $conference['id'] . "</p>";
        echo "<p><strong>Conference Title:</strong> " . $conference['title'] . "</p>";
    }
    echo "</div>";
}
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
                <?php if ($isEdit): ?>
                <!-- Simplified form for editing - admin can only change basic info -->
                <form method="POST" action="<?= BASE_URL ?>admin/conference_form.php">
                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                    <input type="hidden" name="id" value="<?= $conference['id'] ?>">
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Редагування адміністратором</strong><br>
                        Ви можете змінити тільки назву та організатора конференції. Всі інші деталі (опис, дати, логотип) редагуються організатором через його панель.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="title" class="form-label">Назва конференції *</label>
                            <input type="text" class="form-control form-control-lg" id="title" name="title" required
                                   value="<?= htmlspecialchars($conference['title'] ?? '') ?>"
                                   placeholder="Повна назва конференції">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="organizer_email" class="form-label">Організатор конференції *</label>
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
                    
                    <!-- Show current conference details (read-only) -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="bi bi-eye me-2"></i>Поточний стан конференції (тільки для перегляду)</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Статус:</strong> 
                                                <span class="badge bg-<?= $conference['status'] === 'active' ? 'success' : ($conference['status'] === 'draft' ? 'secondary' : 'primary') ?>">
                                                    <?= ucfirst($conference['status']) ?>
                                                </span>
                                            </p>
                                            <p><strong>Видимість:</strong> 
                                                <span class="badge bg-<?= $conference['visibility'] === 'public' ? 'success' : 'secondary' ?>">
                                                    <?= $conference['visibility'] === 'public' ? 'Публічна' : 'Прихована' ?>
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Дата створення:</strong> <?= date('d.m.Y H:i', strtotime($conference['created_at'])) ?></p>
                                            <p><strong>Останнє оновлення:</strong> <?= $conference['updated_at'] ? date('d.m.Y H:i', strtotime($conference['updated_at'])) : 'Не оновлювалось' ?></p>
                                        </div>
                                    </div>
                                    
                                    <?php if (!empty($conference['description']) || !empty($conference['location']) || !empty($conference['start_date'])): ?>
                                    <hr>
                                    <div class="row">
                                        <?php if (!empty($conference['description'])): ?>
                                        <div class="col-12 mb-2">
                                            <p><strong>Опис:</strong> <?= nl2br(htmlspecialchars(substr($conference['description'], 0, 200))) ?><?= strlen($conference['description']) > 200 ? '...' : '' ?></p>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($conference['start_date'])): ?>
                                        <div class="col-md-6">
                                            <p><strong>Початок:</strong> <?= date('d.m.Y H:i', strtotime($conference['start_date'])) ?></p>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($conference['end_date'])): ?>
                                        <div class="col-md-6">
                                            <p><strong>Кінець:</strong> <?= date('d.m.Y H:i', strtotime($conference['end_date'])) ?></p>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($conference['location'])): ?>
                                        <div class="col-md-6">
                                            <p><strong>Місце:</strong> <?= htmlspecialchars($conference['location']) ?></p>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($conference['max_participants'])): ?>
                                        <div class="col-md-6">
                                            <p><strong>Макс. учасників:</strong> <?= $conference['max_participants'] ?></p>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php else: ?>
                                    <div class="text-muted">
                                        <i class="bi bi-info-circle me-2"></i>Організатор ще не заповнив деталі конференції
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                <!-- Simplified form for creation - only title and organizer -->
                <form method="POST" action="<?= BASE_URL ?>admin/create_conference.php">
                    <input type="hidden" name="csrf_token" value="<?= $auth->generateCsrfToken() ?>">
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Спрощене створення конференції</strong><br>
                        Введіть лише назву та оберіть організатора. Конференція буде створена зі статусом "Чернетка" та буде прихована до того, як організатор не заповнить всі деталі.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="title" class="form-label">Назва конференції *</label>
                            <input type="text" class="form-control form-control-lg" id="title" name="title" required
                                   value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                                   placeholder="Введіть повну назву конференції">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="organizer_select" class="form-label">Оберіть організатора зі списку</label>
                            <select class="form-select" id="organizer_select" name="organizer_email">
                                <option value="">-- Оберіть зі списку --</option>
                                <?php foreach ($organizers as $organizer): ?>
                                <option value="<?= htmlspecialchars($organizer['email']) ?>"
                                        <?= ($_POST['organizer_email'] ?? '') === $organizer['email'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($organizer['first_name'] . ' ' . $organizer['last_name']) ?> 
                                    (<?= htmlspecialchars($organizer['email']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="organizer_email_manual" class="form-label">Або введіть email організатора</label>
                            <input type="email" class="form-control" id="organizer_email_manual" 
                                   placeholder="organizer@example.com"
                                   value="<?= htmlspecialchars($_POST['organizer_email_manual'] ?? '') ?>">
                            <div class="form-text">Якщо організатора немає в списку</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="bg-light p-3 rounded">
                                <h6><i class="bi bi-gear me-2"></i>Автоматичні налаштування:</h6>
                                <ul class="mb-0 small text-muted">
                                    <li>Статус: <strong>Чернетка</strong> (організатор зможе змінити пізніше)</li>
                                    <li>Видимість: <strong>Прихована</strong> (до заповнення всіх деталей)</li>
                                    <li>Організатор отримає доступ до редагування конференції</li>
                                    <li>Після заповнення деталей організатор зможе активувати конференцію</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                    
                    <?php if ($isEdit): ?>
                    <!-- Status and visibility fields only for editing -->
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
                            <div class="form-text">Приховані конференції не відображаються на головній</div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($isEdit): ?>
                    <!-- Additional fields only for editing -->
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
                            <label for="submission_deadline" class="form-label">Дедлайн подачі матеріалів</label>
                            <input type="datetime-local" class="form-control" id="submission_deadline" name="submission_deadline"
                                   value="<?= $conference['submission_deadline'] ? date('Y-m-d\TH:i', strtotime($conference['submission_deadline'])) : ($_POST['submission_deadline'] ?? '') ?>">
                        </div>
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
                    <?php endif; ?>
                    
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

// Sync organizer email fields (for create form only)
<?php if (!$isEdit): ?>
const organizerSelect = document.getElementById('organizer_select');
const organizerEmailManual = document.getElementById('organizer_email_manual');

if (organizerSelect && organizerEmailManual) {
    // When selecting from dropdown, clear manual input
    organizerSelect.addEventListener('change', function() {
        if (this.value) {
            organizerEmailManual.value = '';
        }
    });
    
    // When typing manually, clear dropdown selection
    organizerEmailManual.addEventListener('input', function() {
        if (this.value) {
            organizerSelect.value = '';
        }
    });
    
    // Form validation: ensure one of the fields is filled
    document.querySelector('form').addEventListener('submit', function(e) {
        const selectedEmail = organizerSelect.value;
        const manualEmail = organizerEmailManual.value.trim();
        
        if (!selectedEmail && !manualEmail) {
            e.preventDefault();
            alert('Будь ласка, оберіть організатора зі списку або введіть email вручну.');
            return false;
        }
        
        // Set the final organizer_email value
        if (manualEmail) {
            // Create hidden input for manual email
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'organizer_email';
            hiddenInput.value = manualEmail;
            this.appendChild(hiddenInput);
        }
    });
}
<?php endif; ?>
</script>