# Матеріали для LinkedIn

Посилання `[демо]` замінити на адресу живого сайту після деплою.

## Пост (українською)

Зробив курсову з веброзробки, і вона вийшла більшою, ніж просто курсова.

**HackArena** — платформа реєстрації на кібербезпекові змагання й тренінги: CTF, воркшопи з OSINT, форензики, реверсу й криптографії.

Що всередині:
— каталог подій з пошуком, фільтрами й пагінацією;
— реєстрація з чесним лімітом місць: перевірка йде в транзакції з блокуванням рядка, тож останнє місце не дістанеться двом людям одночасно. Перевірив на MySQL: 10 одночасних заявок на 3 місця — прийнято рівно 3;
— електронний квиток з QR-кодом і перевірка квитків на вході;
— пульт організатора: події, обкладинки, архів, статистика з діаграмами, вивантаження учасників у CSV;
— 135 автотестів, вони запускаються на GitHub Actions після кожного push.

Стек: Laravel 13, PHP 8.5, MySQL, Blade, Tailwind CSS 4, Vite, Pest. Дизайн власний — темний «пульт операцій», без готових шаблонів.

Код: https://github.com/kirillo111/hackarena
Демо: [демо]

#Laravel #PHP #WebDevelopment #Cybersecurity #CTF

## Post (English)

My web development coursework turned into a full-fledged product.

**HackArena** is a registration platform for cybersecurity competitions and trainings: CTFs and workshops on OSINT, forensics, reverse engineering and cryptography.

Under the hood:
— event catalog with search, filters and pagination;
— fair seat limits: every registration runs in a database transaction with a row lock, so the last seat never goes to two people at once. Tested on MySQL: 10 concurrent requests for 3 seats, exactly 3 accepted;
— e-tickets with QR codes and check-in validation;
— organizer dashboard: events, cover uploads, archiving, charts, CSV export of attendees;
— 135 automated tests running on GitHub Actions on every push.

Stack: Laravel 13, PHP 8.5, MySQL, Blade, Tailwind CSS 4, Vite, Pest. Custom design, no templates.

Code: https://github.com/kirillo111/hackarena
Live demo: [демо]

#Laravel #PHP #WebDevelopment #Cybersecurity #CTF

## Розділ «Проєкти» (Projects)

**Назва:** HackArena — платформа реєстрації на кіберзмагання та тренінги

**Дата:** грудень 2026

**Опис:**
Вебзастосунок на Laravel 13 для реєстрації на CTF-змагання, воркшопи й тренінги з кібербезпеки. Каталог з фільтрами, реєстрація з лімітом місць (транзакція + блокування рядка), електронні квитки з QR-кодом, пульт організатора зі статистикою й CSV. Архітектура MVC, Eloquent ORM, Form Request-валідація, ролі й middleware, 135 тестів Pest з CI на GitHub Actions. Курсова робота, група С-54.

**Посилання:** https://github.com/kirillo111/hackarena

## Навички (Skills)

Laravel · PHP · MySQL · Eloquent ORM · MVC · Blade · Tailwind CSS · JavaScript · Vite · Pest / PHPUnit · Git · GitHub Actions

## Порада

Після публікації поста встав посилання на репозиторій у розділ **Featured** профілю. Прев'ю з карткою HackArena підтягнеться автоматично (файл `public/og-image.png`). Якщо LinkedIn показує старе прев'ю, онови його через LinkedIn Post Inspector.
