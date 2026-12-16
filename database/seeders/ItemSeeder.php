<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * 18 подій: 14 опублікованих майбутніх, 2 чернетки, 2 архівні (минулі).
 * Дати рахуються від поточного моменту, тому каталог завжди «живий».
 * Ключі active/cancelled — скільки заявок створить ApplicationSeeder.
 */
class ItemSeeder extends Seeder
{
    public const EVENTS = [
        [
            'title' => 'SQL Injection: від основ до обходу WAF',
            'category' => 'web-security', 'type' => 'workshop', 'level' => 'intermediate', 'format' => 'offline',
            'location' => 'Київ, KPI Cyber Lab', 'days' => 5, 'time' => '18:00', 'hours' => 3, 'capacity' => 20,
            'status' => 'published', 'active' => 15, 'cancelled' => 1,
            'description' => "Практичний воркшоп про найстарішу і досі одну з найпоширеніших вразливостей вебу. Розберемо, як формується запит до бази даних, де саме ламається логіка і чому «просто екранувати лапки» не працює.\n\nПрограма: класичні та сліпі (boolean/time-based) ін'єкції, UNION-атаки, читання файлів через СУБД, обхід типових правил WAF. Окремий блок — захист: параметризовані запити, ORM, мінімальні права облікового запису БД.\n\nПотрібен ноутбук з Docker — навчальний стенд розгорнемо на місці.",
        ],
        [
            'title' => 'HackArena CTF: Winter Breach',
            'category' => 'web-security', 'type' => 'ctf', 'level' => 'advanced', 'format' => 'online',
            'location' => 'Онлайн · платформа CTFd', 'days' => 24, 'time' => '10:00', 'hours' => 10, 'capacity' => 150,
            'status' => 'published', 'active' => 40, 'cancelled' => 2,
            'description' => "Головне змагання сезону у форматі Jeopardy: 10 годин, понад 30 завдань у категоріях Web, Crypto, Forensics, Reverse та OSINT.\n\nГрати можна самостійно або командою до 4 осіб. Завдання мають рівні від «розминки» до задач для досвідчених учасників. Після завершення — розбір рішень від авторів завдань і нагородження трійки лідерів.\n\nПравила стандартні: не атакуємо інфраструктуру, не ділимося прапорами, не заважаємо іншим командам.",
        ],
        [
            'title' => 'OSINT: розслідування за відкритими джерелами',
            'category' => 'osint', 'type' => 'training', 'level' => 'beginner', 'format' => 'online',
            'location' => 'Онлайн · Zoom', 'days' => 3, 'time' => '19:00', 'hours' => 2, 'capacity' => 40,
            'status' => 'published', 'active' => 24, 'cancelled' => 1,
            'description' => "Вступний тренінг з розвідки на основі відкритих джерел. Навчимося перевіряти інформацію, знаходити першоджерела й не залишати власних слідів під час пошуку.\n\nУ програмі: пошукові оператори, зворотний пошук зображень, метадані файлів, архіви вебсторінок, базова геолокація фото. Кожна тема закріплюється коротким практичним завданням.\n\nПідходить для тих, хто ніколи не займався OSINT.",
        ],
        [
            'title' => 'Geo-OSINT Challenge',
            'category' => 'osint', 'type' => 'ctf', 'level' => 'intermediate', 'format' => 'online',
            'location' => 'Онлайн · платформа CTFd', 'days' => 17, 'time' => '11:00', 'hours' => 6, 'capacity' => 60,
            'status' => 'published', 'active' => 22, 'cancelled' => 0,
            'description' => "Змагання з геолокації: за фотографією чи коротким відео потрібно встановити точне місце зйомки, а іноді й час.\n\n15 завдань зростаючої складності — від впізнаваних міських пейзажів до кадрів, де зачепитися можна лише за тінь, рослинність чи дорожню розмітку. Бали нараховуються за точність відповіді.",
        ],
        [
            'title' => 'Windows Forensics: артефакти й таймлайни',
            'category' => 'forensics', 'type' => 'workshop', 'level' => 'intermediate', 'format' => 'offline',
            'location' => 'Львів, IT Hub', 'days' => 9, 'time' => '10:00', 'hours' => 6, 'capacity' => 25,
            'status' => 'published', 'active' => 18, 'cancelled' => 1,
            'description' => "Розслідуємо інцидент на робочій станції Windows від першого підозрілого запуску до виводу даних.\n\nРозберемо Prefetch, Amcache, ShellBags, журнали подій, реєстр і LNK-файли. Зберемо єдиний таймлайн дій зловмисника та оформимо висновок так, як це роблять у реальних командах реагування.\n\nОбраз диска для практики видається на місці.",
        ],
        [
            'title' => 'Reverse Night: розбір шкідливого ПЗ',
            'category' => 'reverse-engineering', 'type' => 'workshop', 'level' => 'advanced', 'format' => 'offline',
            'location' => 'Київ, Unit City', 'days' => 12, 'time' => '19:00', 'hours' => 3, 'capacity' => 12,
            'status' => 'published', 'active' => 12, 'cancelled' => 1,
            'description' => "Камерний вечірній воркшоп для тих, хто вже відкривав дизасемблер. Аналізуємо справжній (знешкоджений) зразок шкідливого ПЗ: розпаковування, пошук конфігурації, протокол зв'язку з сервером керування.\n\nІнструменти: Ghidra, x64dbg, PE-bear. Кількість місць обмежена кількістю ізольованих робочих станцій.",
        ],
        [
            'title' => 'Enigma: класична та сучасна криптографія',
            'category' => 'cryptography', 'type' => 'lecture', 'level' => 'beginner', 'format' => 'online',
            'location' => 'Онлайн · YouTube Live', 'days' => 7, 'time' => '18:30', 'hours' => 2, 'capacity' => 100,
            'status' => 'published', 'active' => 26, 'cancelled' => 1,
            'description' => "Лекція про те, як шифри ламали раніше і чому сучасні алгоритми ламаються інакше.\n\nВід шифру Цезаря та машини «Енігма» — до симетричного шифрування, обміну ключами й цифрових підписів. Без складної математики: головне — зрозуміти ідеї та типові помилки реалізацій.",
        ],
        [
            'title' => 'Crypto CTF: RSA Edition',
            'category' => 'cryptography', 'type' => 'ctf', 'level' => 'advanced', 'format' => 'online',
            'location' => 'Онлайн · платформа CTFd', 'days' => 30, 'time' => '12:00', 'hours' => 8, 'capacity' => 80,
            'status' => 'published', 'active' => 20, 'cancelled' => 0,
            'description' => "Тематичний CTF, де всі завдання присвячені RSA та атакам на нього: малий публічний експонент, спільні модулі, атака Вінера, факторизація слабких ключів, padding oracle.\n\nЗнадобляться Python і SageMath. Для новачків перед стартом — 30-хвилинна розминка з теорії.",
        ],
        [
            'title' => 'Blue Team: виявлення атак у SIEM',
            'category' => 'network-defense', 'type' => 'training', 'level' => 'intermediate', 'format' => 'offline',
            'location' => 'Харків, Cyber Range', 'days' => 14, 'time' => '10:00', 'hours' => 8, 'capacity' => 30,
            'status' => 'published', 'active' => 21, 'cancelled' => 1,
            'description' => "Тренінг для аналітиків SOC першої та другої лінії. Працюємо в навчальному SIEM з реальними журналами атак.\n\nЗа день навчимося писати правила кореляції, відрізняти шум від інциденту, розслідувати фішинг і горизонтальне переміщення в мережі. Завершальна вправа — «живий» інцидент з таймером.",
        ],
        [
            'title' => 'Wireshark на практиці',
            'category' => 'network-defense', 'type' => 'workshop', 'level' => 'beginner', 'format' => 'online',
            'location' => 'Онлайн · Zoom', 'days' => 2, 'time' => '18:00', 'hours' => 3, 'capacity' => 50,
            'status' => 'published', 'active' => 30, 'cancelled' => 1,
            'description' => "Перший крок у мережевому аналізі. Відкриємо дампи трафіку і навчимося знаходити в них те, що потрібно: фільтри відображення, відновлення файлів, аналіз DNS і HTTP, пошук паролів, переданих відкритим текстом.\n\nВсі pcap-файли для практики надсилаємо учасникам за день до воркшопу.",
        ],
        [
            'title' => 'Web Security Bootcamp',
            'category' => 'web-security', 'type' => 'training', 'level' => 'beginner', 'format' => 'online',
            'location' => 'Онлайн · Zoom', 'days' => 21, 'time' => '10:00', 'hours' => 5, 'capacity' => 60,
            'status' => 'published', 'active' => 20, 'cancelled' => 0,
            'description' => "Інтенсив для тих, хто пише вебзастосунки й хоче, щоб їх не зламали. Проходимо OWASP Top 10 на прикладах: як виглядає вразливий код, як його експлуатують і як виправити.\n\nФормат — короткі блоки теорії й практика в навчальному застосунку. Знання будь-якої мови вебпрограмування бажане.",
        ],
        [
            'title' => 'Реверс Android-застосунків',
            'category' => 'reverse-engineering', 'type' => 'workshop', 'level' => 'intermediate', 'format' => 'online',
            'location' => 'Онлайн · Discord', 'days' => 26, 'time' => '18:00', 'hours' => 3, 'capacity' => 30,
            'status' => 'published', 'active' => 9, 'cancelled' => 0,
            'description' => "Декомпілюємо APK, читаємо smali, обходимо перевірку SSL pinning і root-детект за допомогою Frida.\n\nНа практиці — навчальний банківський застосунок з кількома «закладеними» вразливостями. Потрібні Android-емулятор і встановлений JADX.",
        ],
        [
            'title' => 'Memory Forensics з Volatility 3',
            'category' => 'forensics', 'type' => 'training', 'level' => 'advanced', 'format' => 'online',
            'location' => 'Онлайн · Zoom', 'days' => 35, 'time' => '10:00', 'hours' => 6, 'capacity' => 25,
            'status' => 'published', 'active' => 5, 'cancelled' => 0,
            'description' => "Аналіз дампів оперативної пам'яті: процеси, мережеві з'єднання, впровадження коду, артефакти шифрувальників.\n\nПрацюємо з Volatility 3 на дампах реальних інцидентів. Наприкінці — самостійне розслідування з письмовим звітом.",
        ],
        [
            'title' => 'Attack & Defense: командне змагання',
            'category' => 'network-defense', 'type' => 'ctf', 'level' => 'advanced', 'format' => 'offline',
            'location' => 'Дніпро, Startup Hub', 'days' => 45, 'time' => '09:00', 'hours' => 10, 'capacity' => 40,
            'status' => 'published', 'active' => 8, 'cancelled' => 0,
            'description' => "Формат, найближчий до реального протистояння: кожна команда отримує однакову інфраструктуру з вразливими сервісами. Потрібно одночасно латати свої сервіси й атакувати сервіси суперників.\n\nКоманди по 4 особи, 10 раундів, автоматична перевірка працездатності сервісів.",
        ],
        [
            'title' => 'Хмарна безпека AWS: IAM та помилки конфігурацій',
            'category' => 'web-security', 'type' => 'workshop', 'level' => 'intermediate', 'format' => 'online',
            'location' => 'Онлайн · Zoom', 'days' => 40, 'time' => '18:00', 'hours' => 3, 'capacity' => 30,
            'status' => 'draft', 'active' => 0, 'cancelled' => 0,
            'description' => 'Чернетка. Типові помилки в налаштуваннях хмарної інфраструктури: надто широкі політики IAM, відкриті S3-бакети, витоки ключів доступу.',
        ],
        [
            'title' => 'Стеганографія: приховані повідомлення',
            'category' => 'cryptography', 'type' => 'lecture', 'level' => 'beginner', 'format' => 'online',
            'location' => 'Онлайн · YouTube Live', 'days' => 50, 'time' => '19:00', 'hours' => 2, 'capacity' => 100,
            'status' => 'draft', 'active' => 0, 'cancelled' => 0,
            'description' => 'Чернетка. Як приховати повідомлення в зображенні, аудіо чи звичайному тексті — і як такі повідомлення знаходять на CTF-змаганнях.',
        ],
        [
            'title' => 'Intro to CTF: перший прапор',
            'category' => 'web-security', 'type' => 'ctf', 'level' => 'beginner', 'format' => 'online',
            'location' => 'Онлайн · платформа CTFd', 'days' => -20, 'time' => '12:00', 'hours' => 4, 'capacity' => 50,
            'status' => 'archived', 'active' => 24, 'cancelled' => 2,
            'description' => 'Навчальне змагання для новачків: 12 простих завдань з поясненнями, щоб розібратися, що таке прапор, як влаштовані CTF і з чого почати.',
        ],
        [
            'title' => 'OSINT Meetup #1',
            'category' => 'osint', 'type' => 'lecture', 'level' => 'beginner', 'format' => 'offline',
            'location' => 'Київ, Креативна платформа «Ізоляція»', 'days' => -45, 'time' => '18:00', 'hours' => 2, 'capacity' => 40,
            'status' => 'archived', 'active' => 20, 'cancelled' => 1,
            'description' => 'Перша зустріч спільноти: три короткі доповіді про реальні OSINT-розслідування та нетворкінг.',
        ],
    ];

    public function run(): void
    {
        $admin = User::where('email', UserSeeder::ADMIN_EMAIL)->firstOrFail();
        $categories = Category::pluck('id', 'slug');

        foreach (self::EVENTS as $index => $event) {
            [$hour, $minute] = array_map('intval', explode(':', $event['time']));
            $startsAt = now()->addDays($event['days'])->setTime($hour, $minute);

            $item = Item::firstOrNew(['title' => $event['title']]);
            $item->fill([
                'category_id' => $categories[$event['category']],
                'description' => $event['description'],
                'type' => $event['type'],
                'level' => $event['level'],
                'format' => $event['format'],
                'location' => $event['location'],
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addHours($event['hours']),
                'capacity' => $event['capacity'],
                'status' => $event['status'],
            ]);
            $item->user_id = $admin->id;

            if (! $item->exists) {
                $item->created_at = now()->subDays(84)->addHours($index * 5);
            }

            $item->save();
        }
    }
}
