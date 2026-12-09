# Обратная связь · v1.1

Laravel-приложение для работы с обращениями. В версии v1.0 форма сохраняла их в JSON-файлы. В v1.1 обращения хранятся в базе данных и доступны через веб-интерфейс и [JSON API](#api-обращений).

## Запуск

Нужны PHP 8.5 с `pdo_sqlite` и Composer. В новом клоне выполните:

```bash
composer install
php -r "copy('.env.example', '.env'); touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate
php artisan db:seed --class=FeedbackSeeder
php artisan serve
```

Откройте [форму обращения](http://127.0.0.1:8000/feedback) или [список обращений](http://127.0.0.1:8000/submissions). Seeder добавляет категории, метки и подсказку для категории «Техническая поддержка».

### Переход с v1.0

В существующей копии сохраните свой `.env` и файлы из `storage/app/private/feedback`. Выполните `composer install`, `php artisan migrate`, `php artisan db:seed --class=FeedbackSeeder` и `php artisan feedback:import`.

Команда перенесёт UUID и исходную дату каждого обращения. Её можно запускать повторно. Уже импортированные обращения сохранят изменения и состояние мягкого удаления. Исходные файлы остаются на диске. Команда сообщает о некорректных файлах и возвращает код 1, если встретила хотя бы один.

## Как проверить связи

| Связь | Действие в приложении |
| --- | --- |
| `Submission::category()` — `BelongsTo` | Выберите категорию в форме и откройте карточку обращения. |
| `Category::submissions()` — `HasMany` | Нажмите на категорию в списке. Страница покажет отфильтрованные записи и число неудалённых обращений в категории. |
| `Submission::tags()`, `Tag::submissions()` — `BelongsToMany` | Назначьте несколько меток и проверьте их в таблице, карточке или JSON-ответе. |
| `Submission::notes()`, `Category::notes()`, `Note::notable()` — `MorphMany` и `MorphTo` | Добавьте заметку в карточке. Выберите категорию «Техническая поддержка», чтобы увидеть заметку, связанную с категорией. |

Фильтры веб-списка и API применяют scopes `withStatus`, `inCategory` и `newestFirst`. Удаление заполняет `deleted_at` и скрывает обращение в обоих интерфейсах.

## Проверки

```bash
php artisan test
postman collection run postman/collections/feedback
```

Коллекция Postman работает с локальным сервером на порту 8000 и создаёт собственное тестовое обращение для проверки API.

## API обращений

Базовый путь — `/api/submissions`. Успешные ответы с обращениями возвращают объект `data`. В списке также есть `links` и `meta` для постраничной навигации. Все операции доступны в учебном приложении локально без авторизации.

| Метод и путь | Назначение | Успех |
| --- | --- | --- |
| `GET /api/submissions` | Список по 15 записей, новые первыми | `200` |
| `POST /api/submissions` | Создать обращение | `201` |
| `GET /api/submissions/{id}` | Просмотреть обращение с заметками | `200` |
| `PUT /api/submissions/{id}` | Обновить все обязательные поля и переданные дополнительные | `200` |
| `PATCH /api/submissions/{id}` | Обновить переданные поля | `200` |
| `DELETE /api/submissions/{id}` | Мягко удалить обращение | `204` |

Фильтры списка: `status=open` или `status=resolved`, `category_id` и `page`. Удалённые обращения скрыты из списка, операции по их UUID возвращают `404`. Ошибки валидации возвращают `422` с полями `message` и `errors`.

Обязательные поля для POST и PUT — `name` (до 100 символов), `email` (Email до 255 символов), `subject` (до 150 символов), `message` (10–2000 символов). Дополнительно можно передать `category_id` (UUID существующей категории или `null`), `tag_ids` (до 20 уникальных целочисленных ID существующих меток) и `is_resolved` (логическое значение, по умолчанию false при создании). Передайте `[]`, чтобы удалить все метки. Идентификаторы категорий и меток доступны в списках выбора веб-формы и в JSON связанных обращений.

Объект обращения содержит `id` (UUID), `name`, `email`, `subject`, `message`, `is_resolved`, `created_at`, `updated_at`, `category` (объект с `id` и `name` или null) и `tags` (массив объектов с `id` и `name`). POST, GET по ID, PUT и PATCH также возвращают `notes` (массив объектов с `id`, `body` и `created_at`).

```bash
curl -X POST http://localhost:8000/api/submissions \
  -H 'Content-Type: application/json' \
  -d '{"name":"Анна","email":"anna@example.com","subject":"Вопрос","message":"Как пользоваться приложением?"}'
```
