# Notification Service(sms/email)

Микросервис массовой отправки уведомлений (SMS/Email) с приоритизацией, статусами и DDD-структурой на Laravel 10.
Основа как sms, но шлюза уже два, и можно легко добавить, зарег-ав в AppServiceProvider

## Технологии
- PHP 8.3, Laravel 10
- PostgreSQL
- Redis
- RabbitMQ
- Docker / docker-compose

## Запуск через Docker
1. Поднять окружение:
```bash
docker-compose up -d --build
```
2. Установить зависимости, если нужно:
```bash
docker exec -i sms-notify-app composer install
```
3. Применить миграции:
```bash
docker exec -i sms-notify-app php /var/www/artisan migrate --force
```
4. Проверить маршруты:
```bash
docker exec -i sms-notify-app php /var/www/artisan route:list --path=api
```

## API
Базовый URL: `http://127.0.0.1:8080`

### Отправка уведомлений
`POST /api/notifications/send`

Пример:
```bash
curl -X POST http://127.0.0.1:8080/api/notifications/send \
  -H 'Content-Type: application/json' \
  -d '{
    "channel": "sms",
    "message": "Your code is 1234",
    "recipient_ids": ["user-1", "user-2"],
    "priority": "high"
  }'
```

Приоритеты:
- `urgent`, `high` - отправка сразу, вне очереди
- `normal`, `low` - через queue dispatch

### Статусы уведомлений
`GET /api/notifications/{recipientId}`

Пример:
```bash
curl "http://127.0.0.1:8080/api/notifications/user-1?status=sent"
```

## API Testing
Postman collection:
- [postman/notification-service.postman_collection.json](/var/www/sms-notify-serv/postman/notification-service.postman_collection.json)

Импортируйте коллекцию в Postman и используйте переменные:
- `base_url` = `http://127.0.0.1:8080`
- `recipient_id` = `user-1`

## Тесты и качество
Запуск тестов:
```bash
docker exec -i sms-notify-app php /var/www/artisan test
```

Статический анализ и стиль:
```bash
docker exec -i sms-notify-app composer analyse
docker exec -i sms-notify-app composer lint  # check lint
docker exec -i sms-notify-app composer format:check
docker exec -i sms-notify-app composer format # fix styling with pint
```

## Текущее состояние
- Реализованы API эндпоинты отправки/получения статусов
- Добавлены unit, feature и integration тесты
- Добавлены миграции и docker-запуск
- Добавлены проверки качества (`phpstan`, `pint`)
- Добавлена Postman collection для тестирования API
- Порты во всех докер-образах, смотрят наружу, для теста! Если нужен prod-ready, - закрыть ports!

## Вопросы/предложения/улучшения, заполняйте issue тут. Не сразу, но - гляну!

позже переведу на Laravel 13+
