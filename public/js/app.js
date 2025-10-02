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

// Global functions for backward compatibility
window.showLoading = showLoading;
window.hideLoading = hideLoading;
window.showNotification = showNotification;
window.ajax = ajax;
window.formatDate = formatDate;
window.truncateText = truncateText;
window.copyToClipboard = copyToClipboard;
window.debounce = debounce;