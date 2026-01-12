# API для подачи и обработки заявок на займ

## Описание проекта

REST API для подачи и обработки заявок на займ, реализованное на Yii2 с использованием Docker Compose.

## Технологический стек

- **Фреймворк**: Yii2
- **Веб-сервер**: Nginx
- **База данных**: PostgreSQL 15
- **Контейнеризация**: Docker Compose
- **PHP**: 8.4

## Установка и запуск

### Требования

- Docker
- Docker Compose

### Запуск проекта

1. Клонируйте репозиторий:
```bash
git clone <repository-url>
cd test-api
```

2. Запустите контейнеры:
```bash
docker-compose up -d --build
```

3. Дождитесь инициализации базы данных (миграции выполняются автоматически)

4. Проверьте доступность API:
```bash
curl http://localhost/requests
```

5. Откройте Swagger UI:
```
http://localhost/swagger.html
```

Или получите OpenAPI спецификацию:
```
http://localhost/swagger.json
```

### Остановка проекта

```bash
docker-compose down
```

Для полной очистки (включая данные БД):
```bash
docker-compose down -v
```

## Параметры подключения к БД

- **Host**: localhost (внутри контейнера: postgres)
- **Port**: 5432
- **Database**: loans
- **User**: user
- **Password**: password

## Swagger документация

API документация доступна через Swagger UI:

- **Swagger UI**: http://localhost/swagger.html
- **OpenAPI JSON**: http://localhost/swagger.json

Swagger UI позволяет:
- Просматривать все доступные эндпоинты
- Тестировать API прямо из браузера
- Видеть схемы запросов и ответов
- Экспортировать OpenAPI спецификацию

## Структура проекта

```
test-api/
├── app/
│   ├── application/
│   │   ├── http/
│   │   │   └── forms/
│   │   └── services/
│   ├── controllers/
│   ├── domain/
│   │   └── LoanRequest/
│   │       ├── entities/
│   │       ├── enums/
│   │       └── repositories/
│   ├── infrastructure/
│   │   ├── dto/
│   │   └── repositories/
│   ├── models/
│   └── openapi/
├── config/
├── docker/
│   ├── nginx/
│   └── php/
├── migrations/
├── runtime/
├── vendor/
├── web/
├── composer.json
├── docker-compose.yml
└── README.md
```

## Лицензия

MIT

