#!/usr/bin/env bash
set -euo pipefail
# stops on any error.

## EXAMPLE fix-perm.sh 33 33 /var/www/sms-notify-serv/

# Настраиваемые параметры (можно переопределить при вызове)
WEB_USER="${1:-www-data}"
WEB_GROUP="${2:-www-data}"
PROJECT_DIR="${3:-.}"

# Проверка существования директории
if [[ ! -d "$PROJECT_DIR" ]]; then
    echo "❌ Ошибка: Директория '$PROJECT_DIR' не существует."
    exit 1
fi

cd "$PROJECT_DIR"

#  Проверка прав root (chown требует суперпользователя)
if [[ $EUID -ne 0 ]]; then
    echo "⚠️  Внимание: Для изменения владельца файлов нужны права root."
    echo "   Запустите: sudo $0 ${WEB_USER} ${WEB_GROUP} ${PROJECT_DIR}"
    exit 1
fi

echo "1. Создаём обязательные директории Laravel (если отсутствуют)..."
mkdir -p storage/framework/{sessions,views,cache,testing}
mkdir -p bootstrap/cache

echo " 2. Устанавливаем владельца рекурсивно: ${WEB_USER}:${WEB_GROUP}..."
chown -R "${WEB_USER}:${WEB_GROUP}" .

echo " 3. Стандартные права: директории 755, файлы 644..."
# Исключаем .git, чтобы не менять метаданные репозитория
find . -path './.git' -prune -o -type d -exec chmod 0755 {} +
find . -path './.git' -prune -o -type f -exec chmod 0644 {} +

echo " 4. Права на записываемые директории (storage & bootstrap/cache)..."
find storage bootstrap/cache -type d -exec chmod 0775 {} +
find storage bootstrap/cache -type f -exec chmod 0664 {} +

echo "  5. Фиксируем критичные файлы..."
[[ -f artisan ]] && chmod 0755 artisan
[[ -f .env ]] && chmod 0600 .env
[[ -f .env.example ]] && chmod 0644 .env.example

echo " Готово. Права и владелец успешно применены."
