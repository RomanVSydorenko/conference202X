/**
 * Conference Management System - JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Form validation helpers
    initFormValidation();
    
    // Table search functionality
    initTableSearch();
    
    // Confirm dialogs
    initConfirmDialogs();
    
    // Photo preview
    initPhotoPreview();
    
    // Drag and drop photo upload
    initDragDropUpload();
});

/**
 * Initialize form validation
 */
function initFormValidation() {
    // Add custom validation styles
    var forms = document.querySelectorAll('.needs-validation');
    
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Email validation
    var emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(function(input) {
        input.addEventListener('blur', function() {
            validateEmail(this);
        });
    });

    // Password confirmation
    var passwordInputs = document.querySelectorAll('input[name="password"]');
    var confirmInputs = document.querySelectorAll('input[name="confirm_password"]');
    
    if (passwordInputs.length && confirmInputs.length) {
        confirmInputs[0].addEventListener('input', function() {
            validatePasswordMatch(passwordInputs[0], this);
        });
    }
}

/**
 * Validate email format
 */
function validateEmail(input) {
    var email = input.value;
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (email && !emailRegex.test(email)) {
        input.setCustomValidity('Введіть коректний email адрес');
        input.classList.add('is-invalid');
    } else {
        input.setCustomValidity('');
        input.classList.remove('is-invalid');
        if (email) input.classList.add('is-valid');
    }
}

/**
 * Validate password match
 */
function validatePasswordMatch(password, confirmPassword) {
    if (password.value !== confirmPassword.value) {
        confirmPassword.setCustomValidity('Паролі не співпадають');
        confirmPassword.classList.add('is-invalid');
    } else {
        confirmPassword.setCustomValidity('');
        confirmPassword.classList.remove('is-invalid');
        if (confirmPassword.value) confirmPassword.classList.add('is-valid');
    }
}

/**
 * Initialize table search functionality
 */
function initTableSearch() {
    var searchInputs = document.querySelectorAll('.table-search');
    
    searchInputs.forEach(function(input) {
        input.addEventListener('keyup', function() {
            var value = this.value.toLowerCase();
            var table = document.querySelector(this.dataset.target);
            var rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(function(row) {
                var text = row.textContent.toLowerCase();
                row.style.display = text.includes(value) ? '' : 'none';
            });
        });
    });
}

/**
 * Initialize confirm dialogs
 */
function initConfirmDialogs() {
    var confirmButtons = document.querySelectorAll('[data-confirm]');
    
    confirmButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            var message = this.dataset.confirm || 'Ви впевнені?';
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });
}

/**
 * Show loading spinner
 */
function showLoading(element, text = 'Завантаження...') {
    element.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status"></span>${text}`;
    element.disabled = true;
}

/**
 * Hide loading spinner
 */
function hideLoading(element, text = 'Готово') {
    element.innerHTML = text;
    element.disabled = false;
}

/**
 * Show notification
 */
function showNotification(message, type = 'info', duration = 3000) {
    var alertClass = type === 'error' ? 'danger' : type;
    var alert = document.createElement('div');
    alert.className = `alert alert-${alertClass} alert-dismissible fade show position-fixed`;
    alert.style.top = '20px';
    alert.style.right = '20px';
    alert.style.zIndex = '9999';
    alert.style.minWidth = '300px';
    
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alert);
    
    // Auto remove after duration
    setTimeout(function() {
        if (alert.parentNode) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, duration);
}

/**
 * AJAX helper function
 */
function ajax(url, options = {}) {
    const defaults = {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    };
    
    const config = Object.assign(defaults, options);
    
    return fetch(url, config)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .catch(error => {
            console.error('AJAX Error:', error);
            showNotification('Помилка при виконанні запиту', 'error');
            throw error;
        });
}

/**
 * Format date
 */
function formatDate(date, format = 'DD.MM.YYYY HH:mm') {
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    const hours = String(d.getHours()).padStart(2, '0');
    const minutes = String(d.getMinutes()).padStart(2, '0');
    
    return format
        .replace('DD', day)
        .replace('MM', month)
        .replace('YYYY', year)
        .replace('HH', hours)
        .replace('mm', minutes);
}

/**
 * Truncate text
 */
function truncateText(text, length = 100) {
    if (text.length <= length) return text;
    return text.substr(0, length) + '...';
}

/**
 * Copy to clipboard
 */
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showNotification('Скопійовано в буфер обміну', 'success', 2000);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        showNotification('Помилка копіювання', 'error');
    });
}

/**
 * Debounce function
 */
function debounce(func, wait, immediate) {
    var timeout;
    return function() {
        var context = this, args = arguments;
        var later = function() {
            timeout = null;
            if (!immediate) func.apply(context, args);
        };
        var callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func.apply(context, args);
    };
}

/**
 * Initialize photo preview functionality
 */
function initPhotoPreview() {
    const photoInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    
    photoInputs.forEach(function(input) {
        input.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                // Validate file
                const validation = validateImageFile(file);
                if (!validation.valid) {
                    showNotification(validation.message, 'error');
                    this.value = ''; // Clear the input
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    showPhotoPreview(e.target.result, file);
                };
                reader.readAsDataURL(file);
            }
        });
    });
}

/**
 * Validate image file
 */
function validateImageFile(file) {
    const maxSize = 5 * 1024 * 1024; // 5MB
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    if (!allowedTypes.includes(file.type)) {
        return {
            valid: false,
            message: 'Підтримуються тільки файли: JPEG, PNG, GIF, WebP'
        };
    }
    
    if (file.size > maxSize) {
        return {
            valid: false,
            message: 'Розмір файлу не повинен перевищувати 5MB'
        };
    }
    
    return { valid: true };
}

/**
 * Show photo preview modal
 */
function showPhotoPreview(imageSrc, file) {
    // Create modal HTML
    const modalHTML = `
        <div class="modal fade" id="photoPreviewModal" tabindex="-1" aria-labelledby="photoPreviewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="photoPreviewModalLabel">
                            <i class="bi bi-eye me-2"></i>Попередній перегляд фото
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Tabs for preview and crop -->
                        <ul class="nav nav-tabs" id="photoTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="preview-tab" data-bs-toggle="tab" data-bs-target="#preview-pane" type="button" role="tab">
                                    <i class="bi bi-eye me-2"></i>Попередній перегляд
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="crop-tab" data-bs-toggle="tab" data-bs-target="#crop-pane" type="button" role="tab">
                                    <i class="bi bi-crop me-2"></i>Обрізати та масштабувати
                                </button>
                            </li>
                        </ul>
                        
                        <div class="tab-content mt-3" id="photoTabContent">
                            <!-- Preview Tab -->
                            <div class="tab-pane fade show active" id="preview-pane" role="tabpanel">
                                <div class="text-center">
                                    <div class="mb-3">
                                        <img src="${imageSrc}" alt="Попередній перегляд" 
                                             class="photo-preview-image img-fluid rounded" style="max-height: 300px;">
                                    </div>
                                    <div class="photo-info">
                                        <div class="row text-start">
                                            <div class="col-4"><strong>Файл:</strong></div>
                                            <div class="col-8">${file.name}</div>
                                        </div>
                                        <div class="row text-start">
                                            <div class="col-4"><strong>Розмір:</strong></div>
                                            <div class="col-8">${formatFileSize(file.size)}</div>
                                        </div>
                                        <div class="row text-start">
                                            <div class="col-4"><strong>Тип:</strong></div>
                                            <div class="col-8">${file.type}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Crop Tab -->
                            <div class="tab-pane fade" id="crop-pane" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="crop-container" style="max-height: 400px; overflow: hidden;">
                                            <img id="cropImage" src="${imageSrc}" alt="Crop Image" style="max-width: 100%; display: block;">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <h6>Налаштування:</h6>
                                        <div class="mb-3">
                                            <label class="form-label">Розмір аватара:</label>
                                            <select class="form-select form-select-sm" id="avatarSize">
                                                <option value="200">200x200 (Рекомендовано)</option>
                                                <option value="150">150x150</option>
                                                <option value="120">120x120</option>
                                                <option value="100">100x100</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Якість JPEG:</label>
                                            <input type="range" class="form-range" id="qualityRange" min="60" max="100" value="85">
                                            <small class="text-muted"><span id="qualityValue">85</span>%</small>
                                        </div>
                                        <div class="mb-3">
                                            <h6>Попередній перегляд:</h6>
                                            <div class="d-flex justify-content-center">
                                                <canvas id="previewCanvas" width="120" height="120" 
                                                        style="border: 2px solid #dee2e6; border-radius: 50%;"></canvas>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-secondary w-100" onclick="resetCrop()">
                                            <i class="bi bi-arrow-clockwise me-1"></i>Скинути
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="me-auto">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Оберіть вкладку "Обрізати" для налаштування розміру
                            </small>
                        </div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-2"></i>Скасувати
                        </button>
                        <button type="button" class="btn btn-primary" onclick="confirmPhotoUpload()">
                            <i class="bi bi-upload me-2"></i>Завантажити
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if present
    const existingModal = document.getElementById('photoPreviewModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Initialize crop functionality
    initCrop(imageSrc, file);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('photoPreviewModal'));
    modal.show();
    
    // Clean up modal after hiding
    document.getElementById('photoPreviewModal').addEventListener('hidden.bs.modal', function() {
        if (cropInstance) {
            cropInstance.destroy();
            cropInstance = null;
        }
        this.remove();
    });
}

/**
 * Confirm photo upload
 */
function confirmPhotoUpload() {
    const modal = bootstrap.Modal.getInstance(document.getElementById('photoPreviewModal'));
    
    // Check if we have cropped image
    const activeTab = document.querySelector('#photoTabs .nav-link.active').id;
    let finalFile = originalFile;
    
    if (activeTab === 'crop-tab' && cropInstance) {
        // Get cropped image data
        const croppedDataURL = getCroppedImageData();
        if (croppedDataURL) {
            // Convert to file
            const fileName = originalFile.name.replace(/\.[^/.]+$/, '') + '_cropped.jpg';
            finalFile = dataURLtoFile(croppedDataURL, fileName);
        }
    }
    
    modal.hide();
    
    // Find the form with file input and update it
    const fileInput = document.querySelector('input[type="file"][accept*="image"]:not([data-processed])');
    if (fileInput) {
        fileInput.setAttribute('data-processed', 'true');
        
        // Create new FileList with our file
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(finalFile);
        fileInput.files = dataTransfer.files;
        
        const form = fileInput.closest('form');
        if (form) {
            showLoading('Завантаження фото...');
            form.submit();
        }
    }
}

/**
 * Format file size
 */
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Global functions for backward compatibility
window.showLoading = showLoading;
window.hideLoading = hideLoading;
window.showNotification = showNotification;
window.ajax = ajax;
window.formatDate = formatDate;
window.truncateText = truncateText;
window.copyToClipboard = copyToClipboard;
window.debounce = debounce;
/**
 * Initialize drag and drop photo upload
 */
function initDragDropUpload() {
    const photoForms = document.querySelectorAll('form[enctype="multipart/form-data"]');
    
    photoForms.forEach(function(form) {
        const fileInput = form.querySelector('input[type="file"][accept*="image"]');
        if (!fileInput) return;
        
        // Create drop zone
        const dropZone = document.createElement('div');
        dropZone.className = 'drag-drop-zone text-center p-4 border border-2 border-dashed rounded d-none';
        dropZone.innerHTML = `
            <i class="bi bi-cloud-upload display-4 text-muted mb-2"></i>
            <p class="mb-0 text-muted">Перетягніть фото сюди або <span class="text-primary">натисніть для вибору</span></p>
        `;
        
        // Insert drop zone after form
        form.parentNode.insertBefore(dropZone, form.nextSibling);
        
        // Handle drag events
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });
        
        dropZone.addEventListener('drop', handleDrop, false);
        dropZone.addEventListener('click', function() {
            fileInput.click();
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        function highlight(e) {
            dropZone.classList.add('border-primary', 'bg-light');
        }
        
        function unhighlight(e) {
            dropZone.classList.remove('border-primary', 'bg-light');
        }
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                fileInput.files = files;
                const event = new Event('change', { bubbles: true });
                fileInput.dispatchEvent(event);
            }
        }
        
        // Show drop zone on drag over page
        document.addEventListener('dragenter', function(e) {
            if (e.dataTransfer.types.includes('Files')) {
                dropZone.classList.remove('d-none');
            }
        });
        
        document.addEventListener('dragleave', function(e) {
            if (!e.relatedTarget || e.relatedTarget === document.body) {
                setTimeout(() => {
                    dropZone.classList.add('d-none');
                }, 100);
            }
        });
        
        document.addEventListener('drop', function(e) {
            dropZone.classList.add('d-none');
        });
    });
}

/**
 * Crop functionality
 */
let cropInstance = null;
let originalFile = null;

/**
 * Initialize crop functionality
 */
function initCrop(imageSrc, file) {
    originalFile = file;
    
    // Wait for tab to be shown
    document.getElementById('crop-tab').addEventListener('shown.bs.tab', function() {
        if (!cropInstance) {
            initSimpleCrop(imageSrc);
        }
    });
    
    // Quality range handler
    document.getElementById('qualityRange').addEventListener('input', function() {
        document.getElementById('qualityValue').textContent = this.value;
        updatePreview();
    });
    
    // Avatar size handler
    document.getElementById('avatarSize').addEventListener('change', function() {
        updatePreview();
    });
}

/**
 * Initialize simple crop functionality
 */
function initSimpleCrop(imageSrc) {
    const img = document.getElementById('cropImage');
    const container = img.parentElement;
    
    // Create crop overlay
    const overlay = document.createElement('div');
    overlay.className = 'crop-overlay';
    overlay.innerHTML = `
        <div class="crop-box" id="cropBox">
            <div class="crop-handle crop-handle-tl"></div>
            <div class="crop-handle crop-handle-tr"></div>
            <div class="crop-handle crop-handle-bl"></div>
            <div class="crop-handle crop-handle-br"></div>
        </div>
    `;
    container.appendChild(overlay);
    
    // Initialize crop box
    const cropBox = document.getElementById('cropBox');
    let isDragging = false;
    let isResizing = false;
    let startX, startY, startWidth, startHeight, startLeft, startTop;
    
    // Make image load properly
    img.onload = function() {
        // Set initial crop box size (80% of image)
        const imgRect = img.getBoundingClientRect();
        const size = Math.min(imgRect.width, imgRect.height) * 0.8;
        const left = (imgRect.width - size) / 2;
        const top = (imgRect.height - size) / 2;
        
        cropBox.style.width = size + 'px';
        cropBox.style.height = size + 'px';
        cropBox.style.left = left + 'px';
        cropBox.style.top = top + 'px';
        
        updatePreview();
    };
    
    // If image is already loaded
    if (img.complete) {
        img.onload();
    }
    
    // Add drag functionality
    addCropDragFunctionality(cropBox, img);
    
    cropInstance = { cropBox, img, overlay };
}

/**
 * Update crop preview
 */
function updatePreview() {
    if (!cropInstance) return;
    
    const canvas = document.getElementById('previewCanvas');
    const ctx = canvas.getContext('2d');
    const img = cropInstance.img;
    const cropBox = cropInstance.cropBox;
    
    // Get crop box dimensions relative to image
    const imgRect = img.getBoundingClientRect();
    const containerRect = img.parentElement.getBoundingClientRect();
    
    const cropRect = cropBox.getBoundingClientRect();
    const relativeLeft = cropRect.left - imgRect.left;
    const relativeTop = cropRect.top - imgRect.top;
    
    // Calculate scale factors
    const scaleX = img.naturalWidth / imgRect.width;
    const scaleY = img.naturalHeight / imgRect.height;
    
    // Crop coordinates in original image
    const sourceX = relativeLeft * scaleX;
    const sourceY = relativeTop * scaleY;
    const sourceWidth = cropRect.width * scaleX;
    const sourceHeight = cropRect.height * scaleY;
    
    // Clear canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Create temporary image
    const tempImg = new Image();
    tempImg.onload = function() {
        // Draw cropped section
        ctx.drawImage(
            tempImg,
            sourceX, sourceY, sourceWidth, sourceHeight,
            0, 0, canvas.width, canvas.height
        );
    };
    tempImg.src = img.src;
}

/**
 * Reset crop
 */
function resetCrop() {
    if (cropInstance && cropInstance.img) {
        const img = cropInstance.img;
        const cropBox = cropInstance.cropBox;
        
        // Reset to initial size (80% of image)
        const imgRect = img.getBoundingClientRect();
        const size = Math.min(imgRect.width, imgRect.height) * 0.8;
        const left = (imgRect.width - size) / 2;
        const top = (imgRect.height - size) / 2;
        
        cropBox.style.width = size + 'px';
        cropBox.style.height = size + 'px';
        cropBox.style.left = left + 'px';
        cropBox.style.top = top + 'px';
        
        updatePreview();
    }
}

/**
 * Get cropped image data
 */
function getCroppedImageData() {
    if (!cropInstance) return null;
    
    const size = parseInt(document.getElementById('avatarSize').value);
    const quality = parseInt(document.getElementById('qualityRange').value) / 100;
    
    const img = cropInstance.img;
    const cropBox = cropInstance.cropBox;
    
    // Get crop box dimensions relative to image
    const imgRect = img.getBoundingClientRect();
    const cropRect = cropBox.getBoundingClientRect();
    const relativeLeft = cropRect.left - imgRect.left;
    const relativeTop = cropRect.top - imgRect.top;
    
    // Calculate scale factors
    const scaleX = img.naturalWidth / imgRect.width;
    const scaleY = img.naturalHeight / imgRect.height;
    
    // Crop coordinates in original image
    const sourceX = relativeLeft * scaleX;
    const sourceY = relativeTop * scaleY;
    const sourceWidth = cropRect.width * scaleX;
    const sourceHeight = cropRect.height * scaleY;
    
    // Create canvas for cropping
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');
    
    // Enable high quality scaling
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    
    // Draw cropped image
    ctx.drawImage(
        img,
        sourceX, sourceY, sourceWidth, sourceHeight,
        0, 0, size, size
    );
    
    return canvas.toDataURL('image/jpeg', quality);
}

/**
 * Convert data URL to File
 */
function dataURLtoFile(dataurl, filename) {
    const arr = dataurl.split(',');
    const mime = arr[0].match(/:(.*?);/)[1];
    const bstr = atob(arr[1]);
    let n = bstr.length;
    const u8arr = new Uint8Array(n);
    
    while(n--){
        u8arr[n] = bstr.charCodeAt(n);
    }
    
    return new File([u8arr], filename, {type: mime});
}

/**
 * Add drag functionality to crop box
 */
function addCropDragFunctionality(cropBox, img) {
    let isDragging = false;
    let isResizing = false;
    let startX, startY, startWidth, startHeight, startLeft, startTop;
    let resizeHandle = null;
    
    // Mouse down on crop box
    cropBox.addEventListener('mousedown', function(e) {
        e.preventDefault();
        
        if (e.target.classList.contains('crop-handle')) {
            // Resizing
            isResizing = true;
            resizeHandle = e.target;
        } else {
            // Dragging
            isDragging = true;
        }
        
        startX = e.clientX;
        startY = e.clientY;
        startWidth = parseInt(getComputedStyle(cropBox).width);
        startHeight = parseInt(getComputedStyle(cropBox).height);
        startLeft = parseInt(getComputedStyle(cropBox).left);
        startTop = parseInt(getComputedStyle(cropBox).top);
        
        document.addEventListener('mousemove', onMouseMove);
        document.addEventListener('mouseup', onMouseUp);
        
        cropBox.style.cursor = isDragging ? 'move' : getResizeCursor(resizeHandle);
    });
    
    function onMouseMove(e) {
        const deltaX = e.clientX - startX;
        const deltaY = e.clientY - startY;
        
        if (isDragging) {
            // Dragging crop box
            const newLeft = startLeft + deltaX;
            const newTop = startTop + deltaY;
            
            // Constrain to image bounds
            const imgRect = img.getBoundingClientRect();
            const parentRect = img.parentElement.getBoundingClientRect();
            
            const maxLeft = imgRect.width - startWidth;
            const maxTop = imgRect.height - startHeight;
            
            cropBox.style.left = Math.max(0, Math.min(newLeft, maxLeft)) + 'px';
            cropBox.style.top = Math.max(0, Math.min(newTop, maxTop)) + 'px';
            
        } else if (isResizing && resizeHandle) {
            // Resizing crop box
            let newWidth = startWidth;
            let newHeight = startHeight;
            let newLeft = startLeft;
            let newTop = startTop;
            
            if (resizeHandle.classList.contains('crop-handle-br')) {
                newWidth = startWidth + deltaX;
                newHeight = startHeight + deltaY;
            } else if (resizeHandle.classList.contains('crop-handle-bl')) {
                newWidth = startWidth - deltaX;
                newHeight = startHeight + deltaY;
                newLeft = startLeft + deltaX;
            } else if (resizeHandle.classList.contains('crop-handle-tr')) {
                newWidth = startWidth + deltaX;
                newHeight = startHeight - deltaY;
                newTop = startTop + deltaY;
            } else if (resizeHandle.classList.contains('crop-handle-tl')) {
                newWidth = startWidth - deltaX;
                newHeight = startHeight - deltaY;
                newLeft = startLeft + deltaX;
                newTop = startTop + deltaY;
            }
            
            // Keep aspect ratio (square)
            const size = Math.max(50, Math.min(newWidth, newHeight));
            
            // Constrain to image bounds
            const imgRect = img.getBoundingClientRect();
            const maxSize = Math.min(imgRect.width - newLeft, imgRect.height - newTop);
            const finalSize = Math.min(size, maxSize);
            
            cropBox.style.width = finalSize + 'px';
            cropBox.style.height = finalSize + 'px';
            
            if (resizeHandle.classList.contains('crop-handle-bl') || 
                resizeHandle.classList.contains('crop-handle-tl')) {
                cropBox.style.left = Math.max(0, newLeft) + 'px';
            }
            
            if (resizeHandle.classList.contains('crop-handle-tr') || 
                resizeHandle.classList.contains('crop-handle-tl')) {
                cropBox.style.top = Math.max(0, newTop) + 'px';
            }
        }
        
        updatePreview();
    }
    
    function onMouseUp() {
        isDragging = false;
        isResizing = false;
        resizeHandle = null;
        cropBox.style.cursor = 'move';
        
        document.removeEventListener('mousemove', onMouseMove);
        document.removeEventListener('mouseup', onMouseUp);
    }
    
    function getResizeCursor(handle) {
        if (handle.classList.contains('crop-handle-tl') || 
            handle.classList.contains('crop-handle-br')) {
            return 'nw-resize';
        } else {
            return 'ne-resize';
        }
    }
}

// Global functions
window.showPhotoPreview = showPhotoPreview;
window.confirmPhotoUpload = confirmPhotoUpload;
window.formatFileSize = formatFileSize;
window.validateImageFile = validateImageFile;
window.resetCrop = resetCrop;