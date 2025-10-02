# Conference Management System 2025

## 📋 Огляд проекту

Професійна система управління науковими конференціями, розроблена з використанням PHP, Bootstrap 5, MySQL та MVC архітектури.

## ✨ Ключові функції

### 👥 Система ролей
- **Адміністратор** - повний доступ до всіх функцій
- **Організатор** - створення та управління конференціями
- **Рецензент** - рецензування матеріалів (майбутня функція)
- **Користувач** - базові функції перегляду та реєстрації

### 🔐 Безпека
- Хешування паролів з cost factor 12
- CSRF захист для всіх форм
- SQL injection захист через PDO
- XSS фільтрація
- Безпечні налаштування сесій

### 📊 Управління користувачами
- Додавання/редагування/видалення користувачів
- Призначення множинних ролей
- Скидання паролів
- Активація/деактивація акаунтів

### 🎯 Управління конференціями
- Створення конференцій з детальним описом
- Статуси: чернетка, активна, завершена, скасована
- Видимість: публічна/прихована
- Призначення організаторів
- Налаштування дат та місця проведення

## 🏗 Архітектура

### MVC Pattern
```
app/
├── Controllers/    # Бізнес-логіка
├── Models/        # Робота з даними
└── Views/         # Представлення UI
```

### База даних
```
users          # Користувачі та їх ролі
conferences    # Інформація про конференції
user_sessions  # Сесії (майбутнє розширення)
```

### Автозавантаження
Система автоматично завантажує класи з папок:
- `app/Controllers/`
- `app/Models/`
- `includes/`

## 🎨 UI/UX

### Bootstrap 5
- Повністю адаптивний дизайн
- Сучасні компоненти
- Кастомні стилі з градієнтами
- Іконки Bootstrap Icons

### Користувацький інтерфейс
- Інтуїтивна навігація
- Flash повідомлення
- Модальні вікна підтвердження
- Валідація форм в реальному часі

## 🔧 Технологічний стек

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** Bootstrap 5, Vanilla JavaScript
- **Architecture:** MVC
- **Security:** PDO, password_hash, CSRF tokens

## 📁 Структура файлів

```
conference202X/
├── 📁 app/
│   ├── 📁 Controllers/     # AuthController, AdminController, BaseController
│   ├── 📁 Models/         # User, Conference, BaseModel
│   └── 📁 Views/          # HTML templates
│       ├── 📁 admin/      # Адміністративні інтерфейси
│       ├── 📁 auth/       # Форми авторизації
│       └── 📁 layouts/    # Базові лейаути
├── 📁 config/
│   ├── 📄 config.php      # Основні налаштування
│   └── 📄 database.php    # Підключення до БД
├── 📁 database/
│   └── 📄 schema.sql      # SQL схема та тестові дані
├── 📁 includes/
│   ├── 📄 Auth.php        # Класс аутентифікації
│   ├── 📄 BaseController.php  # Базовий контролер
│   └── 📄 BaseModel.php   # Базова модель
├── 📁 public/             # Публічні файли (DocumentRoot)
│   ├── 📁 admin/         # Адміністративні сторінки
│   ├── 📁 css/           # Стилі
│   ├── 📁 js/            # JavaScript
│   ├── 📄 index.php      # Головна сторінка
│   ├── 📄 login.php      # Авторизація
│   └── 📄 .htaccess      # Apache конфігурація
├── 📄 README.md          # Детальна документація
├── 📄 INSTALL.md         # Інструкції встановлення
└── 📄 start.sh           # Скрипт швидкого запуску
```

## 🚀 Швидкий старт

```bash
# Клонування
git clone https://github.com/RomanVSydorenko/conference202X.git
cd conference202X

# Автоматичне встановлення
./start.sh

# Або ручне встановлення
mysql -u root -p conference202x < database/schema.sql
cd public && php -S localhost:8000
```

## 🔑 Доступ до системи

**Адміністратор:**
- Email: `admin@conference.com`
- Пароль: `admin123`

**Організатор:**
- Email: `organizer@conference.com`
- Пароль: `admin123`

## 📈 Можливості розширення

### Готові для розвитку
- REST API endpoints
- Завантаження файлів
- Email нотифікації
- Система рецензування
- Календар подій
- Експорт даних

### Приклад додавання нового функціоналу
```php
// 1. Модель (app/Models/Paper.php)
class Paper extends BaseModel {
    protected $table = 'papers';
    // ... методи роботи з доповідями
}

// 2. Контролер (app/Controllers/PaperController.php)
class PaperController extends BaseController {
    public function index() {
        $papers = $this->paperModel->findAll();
        $this->renderLayout('papers/index', ['papers' => $papers]);
    }
}

// 3. Публічний файл (public/papers.php)
$controller = new PaperController();
$controller->index();
```

## 🛡 Безпека

### Реалізовані захисти
- ✅ SQL Injection (PDO prepared statements)
- ✅ XSS (htmlspecialchars, input sanitization)
- ✅ CSRF (tokens для форм)
- ✅ Session hijacking (secure session settings)
- ✅ Directory traversal (.htaccess rules)

### Рекомендації для продакшену
- Використовувати HTTPS
- Налаштувати файрвол
- Регулярні бекапи
- Моніторинг логів
- Оновлення паролів

## 📊 Статистика проекту

- **Файлів коду:** 25+
- **Рядків коду:** 2000+
- **Таблиць БД:** 3
- **Ролей користувачів:** 4
- **Статусів конференцій:** 4

## 🤝 Вклад у проект

1. Fork репозиторію
2. Створіть feature branch
3. Commit зміни
4. Створіть Pull Request

## 📞 Контакти

**Роман Сидоренко**
- 📧 Email: roman.v.sydorenko@edu.lpnu.ua
- 🐙 GitHub: [@RomanVSydorenko](https://github.com/RomanVSydorenko)
- 🏛 Організація: Львівська політехніка

## 📄 Ліцензія

MIT License - використовуйте вільно для навчальних та комерційних проектів.

---

> *"Професійна система управління конференціями з сучасними технологіями та гарною архітектурою"* 

**Status:** ✅ Готово до використання  
**Version:** 1.0  
**Last Updated:** Жовтень 2025