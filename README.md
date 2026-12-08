# Wearly MVC PHP 8

Навчальний веб-додаток інтернет-магазину одягу і взуття на PHP 8 з MVC, ООП, MySQL, JSON API через `fetch` та буферизацією сторінок у класі `Response` залежно від HTTP status code.

## Модулі

- `/news` — новини та акції з фотографіями через URL або завантаження файлу.
- `/catalog` — каталог одягу і взуття з фото товарів через URL або завантаження файлу.
- `/gallery` — сторінка про магазин Wearly.
- `/orders` — форма замовлення.
- `/chat` — особистий чат користувача з консультантом.
- `/login`, `/register`, `/profile` — користувачі сайту, авторизація, профілі та ролі.

Адмін-панель доступна за `/admin` після входу користувача з роллю `admin`. У ній є додавання, редагування та видалення даних, а також кнопка повернення в режим користувача.
Адмін також бачить список користувачів у блоці "Особисті чати" та може вести окрему переписку з кожним.

## Запуск через WAMP

```text
http://localhost/CourseWork/public/
```

Оновлення бази:

```bash
C:\ProgramData\bin\mysql\mysql8.4.7\bin\mysql.exe --default-character-set=utf8mb4 -u root -e "source C:/ProgramData/www/CourseWork/database/schema.sql"
```

## Тестові користувачі

- Адмін: `admin@example.com` / `password`
- Користувач: `user@example.com` / `password`

## Вимоги

- MVC: `app/Controllers`, `app/Models`, `views`.
- Router: `app/Core/Router.php`.
- Response + buffering: `app/Core/Response.php`.
- JSON/fetch API: `public/assets/js/app.js` та маршрути `/api/*`.
- MySQL: PDO у `app/Core/Database.php`, схема у `database/schema.sql`.
