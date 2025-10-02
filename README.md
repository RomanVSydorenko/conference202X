# Conference Management System 2025

Система управління науковими конференціями з використанням PHP, Bootstrap 5, MySQL та MVC архітектури.

## 🚀 Можливості

- **Система ролей**: Адміністратори, організатори, рецензенти, користувачі
- **Управління користувачами**: Додавання, редагування, видалення користувачів
- **Управління конференціями**: Створення та управління конференціями з різними статусами
- **Безпека**: Надійна аутентифікація та авторизація
- **Адаптивний дизайн**: Bootstrap 5 з підтримкою мобільних пристроїв

## 📋 Вимоги

- PHP 7.4 або новіша версія
- MySQL 5.7 або новіша версія
- Apache/Nginx веб-сервер
- Підтримка PDO MySQL

## 🛠 Встановлення

### 1. Клонування проекту

```bash
git clone https://github.com/RomanVSydorenko/conference202X.git
cd conference202X
```

### 2. Налаштування бази даних

1. Створіть нову базу даних MySQL:
```sql
CREATE DATABASE conference202x CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Імпортуйте схему бази даних:
```bash
mysql -u root -p conference202x < database/schema.sql
```

### 3. Налаштування конфігурації

Відредагуйте файл `config/config.php` та оновіть налаштування бази даних:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'conference202x');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### 4. Налаштування веб-сервера

#### Apache
Створіть VirtualHost або розмістіть проект у папку `htdocs`/`www`.

Приклад конфігурації Apache:
```apache
<VirtualHost *:80>
    ServerName conference202x.local
    DocumentRoot /path/to/conference202x/public
    
    <Directory /path/to/conference202x/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx
```nginx
server {
    listen 80;
    server_name conference202x.local;
    root /path/to/conference202x/public;
    index index.php index.html;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## 👥 Демо облікові записи

Після встановлення ви можете використовувати ці тестові акаунти:

### Адміністратор
- **Email**: admin@conference.com
- **Пароль**: admin123

### Організатор
- **Email**: organizer@conference.com  
- **Пароль**: admin123

## 📁 Структура проекту

```
conference202X/
├── app/
│   ├── Controllers/        # Контролери MVC
│   ├── Models/            # Моделі для роботи з даними
│   └── Views/             # Представлення (HTML шаблони)
├── config/                # Конфігураційні файли
├── database/             # SQL схеми та міграції
├── includes/             # Допоміжні класи
├── public/               # Публічні файли (точка входу)
│   ├── admin/           # Адміністративна панель
│   ├── css/             # CSS стилі
│   └── js/              # JavaScript файли
└── README.md
```

## 🎯 Основні функції

### Для адміністраторів

#### Управління користувачами
- Додавання нових користувачів
- Редагування профілів користувачів
- Призначення ролей (admin, organizer, reviewer, user)
- Скидання паролів
- Видалення користувачів

#### Управління конференціями
- Створення нових конференцій
- Редагування інформації про конференції
- Зміна статусу (чернетка, активна, завершена, скасована)
- Налаштування видимості (публічна/прихована)

### Система ролей

#### Адміністратор (admin)
- Повний доступ до всіх функцій системи
- Управління користувачами та їх ролями
- Управління всіма конференціями
- Доступ до статистики та звітів

#### Організатор (organizer)
- Створення та управління власними конференціями
- Перегляд списку учасників
- Налаштування параметрів конференції

#### Рецензент (reviewer)
- Перегляд призначених конференцій
- Рецензування матеріалів (майбутня функція)

#### Користувач (user)
- Реєстрація на конференції
- Перегляд публічних конференцій
- Управління власним профілем

## 🔧 Технічні деталі

### Архітектура MVC

- **Models**: Взаємодія з базою даних через PDO
- **Views**: HTML шаблони з PHP
- **Controllers**: Бізнес-логіка та обробка запитів

### Безпека

- **Хешування паролів**: PASSWORD_DEFAULT з cost 12
- **CSRF захист**: Токени для всіх форм
- **SQL ін'єкції**: Підготовлені запити PDO
- **XSS захист**: Фільтрація введених даних
- **Сесії**: Безпечні налаштування сесій

### База даних

#### Таблиця users
```sql
- id (PRIMARY KEY)
- first_name, last_name
- email (UNIQUE)
- password (hashed)
- workplace
- roles (SET: admin,organizer,reviewer,user)
- is_active
- reset_token, reset_expires
- created_at, updated_at
```

#### Таблиця conferences
```sql
- id (PRIMARY KEY)
- title
- organizer_email
- status (ENUM: draft,active,completed,cancelled)
- visibility (ENUM: public,hidden)
- description, start_date, end_date, location
- max_participants
- created_by (FK to users)
- created_at, updated_at
```

## 🎨 Frontend

- **Bootstrap 5**: Адаптивний UI framework
- **Bootstrap Icons**: Іконки
- **Custom CSS**: Градієнти та анімації
- **JavaScript**: Валідація форм, AJAX запити

## 📱 Адаптивність

Інтерфейс повністю адаптивний і оптимізований для:
- Десктопних комп'ютерів
- Планшетів
- Мобільних телефонів

## 🔄 Розвиток

### Додавання нових функцій

1. Створіть модель у `app/Models/`
2. Додайте контролер у `app/Controllers/`
3. Створіть представлення у `app/Views/`
4. Додайте маршрути у `public/`

### Структура контролера

```php
<?php
class YourController extends BaseController {
    public function index() {
        $data = $this->yourModel->findAll();
        $this->renderLayout('your/view', ['data' => $data]);
    }
}
```

## 🚨 Відомі проблеми

1. **Email відправка**: Наразі використовується заглушка для відновлення паролю
2. **Файли**: Завантаження файлів не реалізоване
3. **API**: REST API не реалізоване

## 📈 Майбутні функції

- [ ] REST API
- [ ] Завантаження файлів
- [ ] Email нотифікації
- [ ] Система рецензування
- [ ] Розширена статистика
- [ ] Експорт даних
- [ ] Багатомовність
- [ ] Календар подій

## 🐛 Повідомлення про помилки

Створюйте issues у GitHub репозиторії з детальним описом проблеми.

## 📄 Ліцензія

MIT License

## 👨‍💻 Автор

**Роман Сидоренко**
- Email: roman.v.sydorenko@edu.lpnu.ua
- GitHub: [@RomanVSydorenko](https://github.com/RomanVSydorenko)

---

*Conference Management System 2025 - Професійна система для управління науковими конференціями*