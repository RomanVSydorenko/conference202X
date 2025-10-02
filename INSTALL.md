# Швидкий запуск Conference Management System

## 🚀 Встановлення за 5 хвилин

### 1. Створення бази даних
```bash
# Увійдіть в MySQL
mysql -u root -p

# Створіть базу даних
CREATE DATABASE conference202x CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# Імпортуйте схему
mysql -u root -p conference202x < database/schema.sql
```

### 2. Налаштування конфігурації
Відредагуйте `config/config.php` - змініть налаштування бази даних якщо потрібно:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'conference202x');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
```

### 3. Запуск на localhost
```bash
# Запустіть PHP вбудований сервер
cd public
php -S localhost:8000

# Або скопіюйте проект до папки веб-сервера
# cp -r conference202X /var/www/html/
# або до htdocs для XAMPP
```

### 4. Доступ до системи

Відкрийте браузер: `http://localhost:8001`

**Тестові акаунти:**

**Адміністратор:**
- Email: `admin@conference.com`
- Пароль: `admin123`

**Організатор:**
- Email: `organizer@conference.com` 
- Пароль: `admin123`

## 📋 Перевірка функціональності

### Адміністратор
1. Увійдіть як адміністратор
2. Перейдіть в Адміністрування → Панель керування
3. Перегляньте користувачів: Адміністрування → Користувачі
4. Створіть нового користувача
5. Перегляньте конференції: Адміністрування → Конференції
6. Створіть нову конференцію

### Користувач
1. Зареєструйте нового користувача
2. Увійдіть в систему
3. Перегляньте публічні конференції

## 🛠 Налаштування для продакшену

### Apache Virtual Host
```apache
<VirtualHost *:80>
    ServerName conference.yourdomain.com
    DocumentRoot /path/to/conference202x/public
    
    <Directory /path/to/conference202x/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/conference_error.log
    CustomLog ${APACHE_LOG_DIR}/conference_access.log combined
</VirtualHost>
```

### Nginx
```nginx
server {
    listen 80;
    server_name conference.yourdomain.com;
    root /path/to/conference202x/public;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(ht|git) {
        deny all;
    }
}
```

### Безпека для продакшену
1. Змініть паролі за замовчуванням
2. Встановіть HTTPS
3. Налаштуйте файрвол
4. Обмежте доступ до папок config/, includes/, database/
5. Встановіть регулярні бекапи бази даних

### Backup команда
```bash
mysqldump -u root -p conference202x > backup_$(date +%Y%m%d_%H%M%S).sql
```

## 🔧 Розвиток

### Додавання нових функцій
1. Модель: `app/Models/YourModel.php`
2. Контролер: `app/Controllers/YourController.php`  
3. Представлення: `app/Views/your/view.php`
4. Публічний файл: `public/your_page.php`

### Структура нового контролера
```php
<?php
class YourController extends BaseController {
    public function index() {
        $this->renderLayout('your/index', $data);
    }
}
```

## 📞 Підтримка

- 🐛 Issues: [GitHub Issues](https://github.com/RomanVSydorenko/conference202X/issues)
- 📧 Email: roman.v.sydorenko@edu.lpnu.ua
- 📚 Документація: README.md

---
*Готово! Система готова до використання* ✅