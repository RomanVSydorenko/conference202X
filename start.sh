#!/bin/bash

# Conference Management System - Quick Start Script
# Роман Сидоренко - 2025

echo "🚀 Conference Management System - Швидкий запуск"
echo "================================================"

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP не встановлено. Встановіть PHP 7.4+ та спробуйте знову."
    exit 1
fi

# Check if MySQL is installed
if ! command -v mysql &> /dev/null; then
    echo "❌ MySQL не встановлено. Встановіть MySQL та спробуйте знову."
    exit 1
fi

echo "✅ PHP та MySQL знайдено"

# Check current directory
if [ ! -f "config/config.php" ]; then
    echo "❌ Запустіть скрипт з кореневої директорії проекту"
    exit 1
fi

echo "✅ Проект знайдено"

# Database setup
echo ""
echo "📊 Налаштування бази даних..."
read -p "MySQL користувач (root): " MYSQL_USER
MYSQL_USER=${MYSQL_USER:-root}

read -s -p "MySQL пароль: " MYSQL_PASSWORD
echo ""

read -p "Назва бази даних (conference202x): " DB_NAME
DB_NAME=${DB_NAME:-conference202x}

# Create database
echo "Створення бази даних..."
mysql -u "$MYSQL_USER" -p"$MYSQL_PASSWORD" -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if [ $? -eq 0 ]; then
    echo "✅ База даних створена"
else
    echo "❌ Помилка створення бази даних"
    exit 1
fi

# Import schema
echo "Імпорт схеми бази даних..."
mysql -u "$MYSQL_USER" -p"$MYSQL_PASSWORD" "$DB_NAME" < database/schema.sql

if [ $? -eq 0 ]; then
    echo "✅ Схема імпортована"
else
    echo "❌ Помилка імпорту схеми"
    exit 1
fi

# Update config if needed
if [ "$DB_NAME" != "conference202x" ] || [ "$MYSQL_USER" != "root" ]; then
    echo "Оновлення конфігурації..."
    # This would require more complex sed commands to update the config
    echo "⚠️  Будь ласка, вручну оновіть config/config.php з правильними даними підключення"
fi

# Start development server
echo ""
echo "🌐 Запуск веб-сервера..."
echo "Сервер буде доступний за адресою: http://localhost:8000"
echo ""
echo "📋 Тестові акаунти:"
echo "Адміністратор: admin@conference.com / admin123"
echo "Організатор: organizer@conference.com / admin123"
echo ""
echo "Натисніть Ctrl+C для зупинки сервера"
echo "================================================"

cd public
php -S localhost:8000