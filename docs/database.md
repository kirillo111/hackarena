# База даних HackArena

СУБД — MySQL 8.4 або новіша, розроблено на MySQL 9.7 (кодування `utf8mb4`, порівняння `utf8mb4_unicode_ci`). Структура створюється міграціями Laravel (`database/migrations`), демонстраційні дані — сидерами (`database/seeders`).

![ER-діаграма](er-diagram.svg)

```mermaid
erDiagram
    users ||--o{ items : "створює (user_id)"
    users ||--o{ applications : "подає (user_id)"
    categories ||--o{ items : "містить (category_id)"
    items ||--o{ applications : "отримує (item_id)"

    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        varchar role "user | admin"
        timestamp created_at
    }
    categories {
        bigint id PK
        varchar name UK
        varchar slug UK
        varchar code UK "WEB, OSN, DFR…"
        varchar description
        varchar color "#RRGGBB"
    }
    items {
        bigint id PK
        bigint category_id FK
        bigint user_id FK
        varchar title
        text description
        varchar type "ctf | workshop | training | lecture"
        varchar level "beginner | intermediate | advanced"
        varchar format "online | offline"
        varchar location
        datetime starts_at
        datetime ends_at
        int capacity
        varchar status "draft | published | archived"
        varchar image_path
    }
    applications {
        bigint id PK
        bigint user_id FK
        bigint item_id FK
        varchar status "active | cancelled"
        varchar ticket_code UK "HA-XXXX-XXXX"
        timestamp cancelled_at
    }
```

## Таблиці

### `users` — користувачі

Стандартна таблиця Laravel, до якої окремою міграцією (`2026_01_01_000100_add_role_to_users_table`) додано поле `role`.

| Поле | Тип | Опис |
|---|---|---|
| `id` | bigint, PK | Ідентифікатор |
| `name` | varchar(255) | Ім'я та прізвище |
| `email` | varchar(255), UNIQUE | Електронна пошта (зберігається в нижньому регістрі) |
| `password` | varchar(255) | Хеш пароля (bcrypt), відкритий пароль не зберігається |
| `role` | varchar(20), INDEX | `user` — учасник, `admin` — адміністратор. За замовчуванням `user` |
| `remember_token` | varchar(100) | Токен для «Запам'ятати мене» |
| `created_at`, `updated_at` | timestamp | Дати створення та зміни |

### `categories` — напрями подій

| Поле | Тип | Опис |
|---|---|---|
| `id` | bigint, PK | Ідентифікатор |
| `name` | varchar(100), UNIQUE | Назва напряму (Web Security, OSINT…) |
| `slug` | varchar(100), UNIQUE | Частина адреси для фільтра: `/items?category=osint` |
| `code` | varchar(6), UNIQUE | Короткий код для інтерфейсу: WEB, OSN, DFR, CRY, REV, NET |
| `description` | varchar(500), NULL | Опис напряму |
| `color` | varchar(7) | Колір напряму в інтерфейсі |

### `items` — події (CTF, воркшопи, тренінги, лекції)

| Поле | Тип | Опис |
|---|---|---|
| `id` | bigint, PK | Ідентифікатор |
| `category_id` | bigint, FK → `categories.id`, RESTRICT | Напрям |
| `user_id` | bigint, FK → `users.id`, RESTRICT | Адміністратор, який створив подію |
| `title` | varchar(150), INDEX | Назва |
| `description` | text | Опис |
| `type` | varchar(20) | `ctf`, `workshop`, `training`, `lecture` |
| `level` | varchar(20) | `beginner`, `intermediate`, `advanced` |
| `format` | varchar(20) | `online`, `offline` |
| `location` | varchar(150), NULL | Місце проведення (обов'язкове для офлайн-подій) |
| `starts_at` | datetime | Початок |
| `ends_at` | datetime, NULL | Завершення |
| `capacity` | int unsigned | Кількість місць |
| `status` | varchar(20) | `draft` — чернетка, `published` — опубліковано, `archived` — архів |
| `image_path` | varchar(255), NULL | Шлях до обкладинки на диску `public` |

Складений індекс `(status, starts_at)` прискорює головний запит каталогу: «опубліковані події з датою початку в майбутньому».

### `applications` — заявки (реєстрації на події)

| Поле | Тип | Опис |
|---|---|---|
| `id` | bigint, PK | Ідентифікатор |
| `user_id` | bigint, FK → `users.id`, CASCADE | Учасник |
| `item_id` | bigint, FK → `items.id`, RESTRICT | Подія |
| `status` | varchar(20) | `active` — активна, `cancelled` — скасована |
| `ticket_code` | varchar(20), UNIQUE | Код електронного квитка, формат `HA-XXXX-XXXX` |
| `cancelled_at` | timestamp, NULL | Час скасування |

Обмеження `UNIQUE (user_id, item_id)` гарантує на рівні СУБД, що в одного користувача є щонайбільше одна заявка на подію. Скасована заявка не видаляється: при повторному поданні вона знову стає активною з тим самим кодом квитка.

## Зв'язки

| Зв'язок | Тип | У моделях Eloquent | При видаленні |
|---|---|---|---|
| `categories` → `items` | 1 : N | `Category::items()` / `Item::category()` | RESTRICT: напрям із подіями видалити не можна |
| `users` → `items` | 1 : N | `User::items()` / `Item::author()` | RESTRICT |
| `users` → `applications` | 1 : N | `User::applications()` / `Application::user()` | CASCADE: заявки видаляються разом з користувачем |
| `items` → `applications` | 1 : N | `Item::applications()` / `Application::item()` | RESTRICT: подію із заявками видалити не можна, лише архівувати |

## Як рахуються вільні місця

Вільні місця не зберігаються окремим полем, щоб не було розбіжностей. Вони обчислюються підзапитом:

```
вільно = capacity − COUNT(applications WHERE item_id = items.id AND status = 'active')
```

Під час подання заявки рядок події блокується (`SELECT … FOR UPDATE` у транзакції), тому дві одночасні заявки не можуть зайняти одне й те саме останнє місце.

## Демонстраційні дані

Команда `php artisan migrate:fresh --seed` створює:

| Вимога методички | Фактично |
|---|---|
| 1 адміністратор | 1 (`admin@hackarena.test`) |
| ≥ 2 користувачі | 50 учасників, серед них демо-учасниця `user@hackarena.test` |
| ≥ 3 категорії | 6 напрямів |
| ≥ 15 подій, з них ≥ 12 опублікованих | 18: 14 опублікованих, 2 чернетки, 2 архівні |
| ≥ 10 активних і ≥ 2 скасовані заявки | 314 активних і 12 скасованих |
| 1 подія без вільних місць | «Reverse Night: розбір шкідливого ПЗ» — 12 з 12 |

Сидери детерміновані: повторний запуск `php artisan db:seed` не створює дублікатів.
