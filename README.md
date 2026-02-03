# CRM API - Тестове завдання

API-сервіс для роботи з лідами та дзвінками в CRM системі.

## Встановлення

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

## API Endpoints

### 1. Створення ліда
```
POST /api/leads
Content-Type: application/json

{
  "name": "John Smith",
  "phone": "+380501234567"
}
```

### 2. Додавання дзвінка до ліда
```
POST /api/leads/{lead_id}/calls
Content-Type: application/json

{
  "duration": 120,
  "result": "success",
  "manager_id": 1
}
```

Можливі значення `result`: `no_answer`, `callback_later`, `success`

### 3. Отримання списку лідів менеджера
```
GET /api/managers/{manager_id}/leads
```

Відповідь:
```json
{
  "data": [
    {
      "id": 1,
      "name": "John Smith",
      "status": "in_progress",
      "calls_count": 2,
      "total_call_duration": 240
    }
  ]
}
```

## Бізнес-логіка

Автоматичні зміни статусу ліда реалізовані в **CallObserver** (`app/Observers/CallObserver.php`):

1. **Перший дзвінок** → статус `new` змінюється на `in_progress`
2. **Призначення менеджера** → якщо у ліда немає менеджера, він закріплюється за менеджером, який створив перший дзвінок (реалізовано в `CallController::store`)
3. **Успішний дзвінок** → якщо `result = success`, статус стає `won`
4. **3 невдалі дзвінки підряд** → якщо останні 3 дзвінки мають `result = no_answer`, статус стає `lost`

## Структура коду

- **Models** (`app/Models/`) - Eloquent моделі з відносинами
- **Migrations** (`database/migrations/`) - структура бази даних
- **Controllers** (`app/Http/Controllers/Api/`) - обробники API запитів
- **Requests** (`app/Http/Requests/`) - валідація вхідних даних
- **Resources** (`app/Http/Resources/`) - форматування JSON відповідей
- **Observers** (`app/Observers/`) - бізнес-логіка при створенні дзвінків
