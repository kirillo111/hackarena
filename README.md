# HackArena

Платформа реєстрації на кібербезпекові змагання та тренінги: CTF, воркшопи, лекції. Каталог подій із фільтрами, реєстрація з чесним лімітом місць, електронний квиток із QR-кодом і панель організатора зі статистикою.

Курсова робота з веброзробки — «Розроблення вебзастосунку платформи реєстрації на кібербезпекові змагання та тренінги «HackArena» з використанням фреймворку Laravel». Виконав курсант групи С-54 Кирило Шарудило (варіант № 21).

**Онлайн-демо:** https://hackarena-zsj9.onrender.com · вхід у демо-режимі — кнопками «Адміністратор» / «Учасник» на сторінці входу.

[![tests](https://github.com/kirillo111/hackarena/actions/workflows/tests.yml/badge.svg)](https://github.com/kirillo111/hackarena/actions/workflows/tests.yml)
![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP 8.5](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-9.7-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)

![Головна сторінка HackArena](docs/screenshots/home.jpg)

## Можливості

**Для відвідувача й учасника**

- каталог подій: пошук, фільтри за напрямом, типом, датами й вільними місцями, сортування, пагінація по 9;
- сторінка події з живим таймером до старту та шкалою заповнення місць;
- реєстрація й вхід (ролі «учасник» / «адміністратор»);
- заявка в один клік: ліміт місць перевіряється в транзакції з блокуванням рядка, тож останнє місце не дістанеться двом людям одночасно;
- скасування та відновлення заявки з тим самим квитком;
- особистий кабінет і електронний квиток із QR-кодом (друк / PDF).

**Для організатора (`/admin`)**

- створення, редагування, архівування подій, завантаження обкладинок;
- подію із заявками не можна видалити — лише архівувати;
- список учасників події та вивантаження в CSV (відкривається в Excel з кирилицею);
- перевірка квитків за QR-кодом або вручну;
- статистика: показники, топ-5 подій, діаграми за напрямами й тижнями;
- список користувачів з пошуком.

## Скриншоти

| Каталог з фільтрами | Сторінка події |
|---|---|
| ![Каталог](docs/screenshots/catalog.jpg) | ![Сторінка події](docs/screenshots/event.jpg) |
| **Особистий кабінет** | **Електронний квиток з QR-кодом** |
| ![Кабінет](docs/screenshots/dashboard.jpg) | ![Квиток](docs/screenshots/ticket.jpg) |
| **Пульт організатора** | **Статистика** |
| ![Пульт організатора](docs/screenshots/admin.jpg) | ![Статистика](docs/screenshots/stats.jpg) |

<p align="center">
  <img src="docs/screenshots/mobile-home.jpg" width="260" alt="Головна на телефоні">
  &nbsp;
  <img src="docs/screenshots/mobile-event.jpg" width="260" alt="Сторінка події на телефоні">
</p>

## Стек

| | |
|---|---|
| Backend | PHP 8.5, Laravel 13, Eloquent ORM, Form Request, Policies |
| Frontend | Blade, Tailwind CSS 4, Vite, JavaScript (без фреймворків) |
| База даних | MySQL 8.4+ (розроблено й перевірено на MySQL 9.7) |
| Тести | Pest 5 (Feature-тести на SQLite у пам'яті) |
| Інше | bacon/bacon-qr-code — QR-коди у SVG |

## База даних

Чотири таблиці: `users`, `categories`, `items` (події), `applications` (заявки). Пара `user_id + item_id` у заявках унікальна, подію із заявками база не дасть видалити (`RESTRICT`). Докладно — у [docs/database.md](docs/database.md).

![ER-діаграма](docs/er-diagram.svg)

## Встановлення

Потрібні: PHP 8.4+, Composer, Node.js 20+, MySQL 8.4 або новіший. Найпростіше — [Laravel Herd](https://herd.laravel.com) (PHP і Composer) та [DBngin](https://dbngin.com) (MySQL).

1. Клонувати репозиторій і встановити залежності:

   ```bash
   git clone https://github.com/kirillo111/hackarena.git
   cd hackarena
   composer install
   npm install
   ```

2. Створити файл налаштувань і ключ застосунку:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Створити базу даних `hackarena` (кодування `utf8mb4`) і за потреби змінити доступ у `.env`:

   ```sql
   CREATE DATABASE hackarena CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. Створити таблиці, заповнити демо-даними та підключити сховище файлів:

   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. Зібрати фронтенд:

   ```bash
   npm run build
   ```

Сайт відкривається за адресою з `APP_URL` (у Herd — `http://hackarena.test`). Для розробки з гарячим перезавантаженням стилів — `composer run dev`.

Швидкий старт без MySQL: у `.env` вказати `DB_CONNECTION=sqlite` і прибрати інші `DB_*` — Laravel створить файл `database/database.sqlite`.

## Демо-доступ

| Роль | E-mail | Пароль |
|---|---|---|
| Адміністратор | `admin@hackarena.test` | `password` |
| Учасник | `user@hackarena.test` | `password` |

Локально (`APP_ENV=local`) на сторінці входу є кнопки швидкого входу для обох ролей.

Для публічної демо-версії в `.env` вмикається `HACKARENA_DEMO=true`: з'являються кнопки швидкого входу й банер «демо», а команда `php artisan hackarena:reset-demo` щоночі о 04:00 відновлює демодані й видаляє завантажені обкладинки. Для цього на сервері потрібен cron: `* * * * * php artisan schedule:run`.

### Онлайн-версія (Render)

Онлайн-демо працює на безкоштовному тарифі [Render](https://render.com) з Docker-образу з цього репозиторію (`Dockerfile`, папка `docker/`): Apache + PHP 8.5, база SQLite всередині контейнера. Під час кожного запуску контейнер сам створює таблиці й заповнює демодані (`migrate:fresh --seed`), тож зміни відвідувачів не зберігаються. Після 15 хвилин без відвідувачів сервіс засинає — перше відкриття після паузи триває близько хвилини.

Демо-дані: 6 напрямів, 18 подій (14 опублікованих, 2 чернетки, 2 архівні), 51 користувач, понад 300 заявок, одна подія повністю заповнена.

## Тести

```bash
php artisan test
```

145 тестів, серед них 18 обов'язкових сценаріїв перевірки з розділу 7 методички — у тому ж порядку й з тими самими очікуваними результатами:

```bash
php artisan test --filter=Сценарій
```

Тести перевіряють права доступу, валідацію, завантаження файлів, ліміт місць і контрольний приклад з методички (20 місць, 15 заявок → 5 вільних → після заявки 4), фільтри каталогу, статистику та демо-дані.

Тести запускаються автоматично на GitHub Actions після кожного push (разом із перевіркою стилю Pint і збіркою фронтенду). Працюють на SQLite у пам'яті. Блокування рядка `SELECT … FOR UPDATE` реально діє лише в MySQL, тому одночасні заявки перевірено окремо на MySQL 9.7: 10 паралельних процесів подали заявки на подію з 3 місцями — прийнято рівно 3, решта 7 отримали відмову «вільних місць не залишилося».

## Структура

```
app/
  Http/Controllers/        публічні контролери, Auth/ і Admin/
  Http/Requests/           валідація форм (Form Request)
  Http/Middleware/         EnsureAdmin — доступ лише для адміністратора
  Models/                  User, Category, Item (подія), Application (заявка)
  Policies/                ApplicationPolicy — доступ до квитка
  Services/                ApplicationService (заявки), StatisticsService
  Support/QrCode.php       генерація QR-коду
database/
  migrations/  factories/  seeders/
resources/
  css/app.css              тема Tailwind 4
  js/modules/              таймери, фільтри, діалог підтвердження, прев'ю зображень
  views/                   Blade: layouts, components, pages, items, admin, errors
lang/uk/                   українські повідомлення та форми множини
docs/                      аналіз предметної області, опис і ER-діаграма БД, скриншоти,
                           пояснювальна записка, шпаргалка до захисту
tests/Feature/             Feature-тести (Pest)
```

## Автор

Кирило Шарудило, група С-54 — [GitHub](https://github.com/kirillo111) · [LinkedIn](https://www.linkedin.com/in/kyrylo-sharudylo-bbb016319/)
