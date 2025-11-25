### Требования
-  **8.4**
- Composer
- SQLite

# 1. Установить зависимости
composer install

# 2. Настроить окружение
cp .env.example .env
php artisan key:generate

# 3. Настроить БД
touch database/database.sqlite
В .env должно быть:
# DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database/database.sqlite

# 4. Запустить миграции и сиды (создаст статусы и админа)
php artisan migrate --seed

# 5. Собрать фронтенд
npm install && npm run dev

# 6. Запустить сервер
php artisan serve

# 6. Доступ под администратором
admin@example.com,
password - password.
