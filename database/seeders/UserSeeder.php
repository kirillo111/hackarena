<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * 1 адміністратор + 50 учасників. Імена узгоджені з поштою,
 * дати реєстрації розподілені в минулому.
 */
class UserSeeder extends Seeder
{
    public const ADMIN_EMAIL = 'admin@hackarena.test';

    public const DEMO_USER_EMAIL = 'user@hackarena.test';

    /** Ім'я => частина пошти до @ */
    private const PARTICIPANTS = [
        'Кіра Василенко' => 'kira.vasylenko', 'Андрій Мельник' => 'andrii.melnyk',
        'Марія Шевченко' => 'mariia.shevchenko', 'Дмитро Бондаренко' => 'dmytro.bondarenko',
        'Ірина Ткаченко' => 'iryna.tkachenko', 'Олександр Кравченко' => 'oleksandr.kravchenko',
        'Наталія Олійник' => 'nataliia.oliinyk', 'Максим Лисенко' => 'maksym.lysenko',
        'Софія Руденко' => 'sofiia.rudenko', 'Богдан Савченко' => 'bohdan.savchenko',
        'Анастасія Петренко' => 'anastasiia.petrenko', 'Тарас Мороз' => 'taras.moroz',
        'Юлія Павленко' => 'yuliia.pavlenko', 'Владислав Гончаренко' => 'vladyslav.honcharenko',
        'Катерина Клименко' => 'kateryna.klymenko', 'Артем Марченко' => 'artem.marchenko',
        'Вікторія Пономаренко' => 'viktoriia.ponomarenko', 'Денис Литвиненко' => 'denys.lytvynenko',
        'Олена Ковальчук' => 'olena.kovalchuk', 'Ігор Захарченко' => 'ihor.zakharchenko',
        'Дарина Яковенко' => 'daryna.yakovenko', 'Роман Тимошенко' => 'roman.tymoshenko',
        'Аліна Карпенко' => 'alina.karpenko', 'Євген Остапенко' => 'yevhen.ostapenko',
        'Христина Гаврилюк' => 'khrystyna.havryliuk', 'Назар Федоренко' => 'nazar.fedorenko',
        'Оксана Сидоренко' => 'oksana.sydorenko', 'Віталій Кузьменко' => 'vitalii.kuzmenko',
        'Ольга Білик' => 'olha.bilyk', 'Сергій Поліщук' => 'serhii.polishchuk',
        'Валерія Степаненко' => 'valeriia.stepanenko', 'Микола Тарасенко' => 'mykola.tarasenko',
        'Діана Демченко' => 'diana.demchenko', 'Ярослав Коваленко' => 'yaroslav.kovalenko',
        'Людмила Гуменюк' => 'liudmyla.humeniuk', 'Олег Нестеренко' => 'oleh.nesterenko',
        'Тетяна Іваненко' => 'tetiana.ivanenko', 'Павло Мартинюк' => 'pavlo.martyniuk',
        'Єлизавета Лук\'яненко' => 'yelyzaveta.lukianenko', 'Антон Гриценко' => 'anton.hrytsenko',
        'Вероніка Чорновол' => 'veronika.chornovol', 'Іван Симоненко' => 'ivan.symonenko',
        'Мирослава Дорошенко' => 'myroslava.doroshenko', 'Костянтин Зінченко' => 'kostiantyn.zinchenko',
        'Злата Головко' => 'zlata.holovko', 'Степан Бойко' => 'stepan.boiko',
        'Василь Лозинський' => 'vasyl.lozynskyi', 'Поліна Самойленко' => 'polina.samoilenko',
        'Ілля Приходько' => 'illia.prykhodko',
    ];

    public function run(): void
    {
        $password = Hash::make(config('hackarena.demo_password'));

        $this->upsert('Адміністратор HackArena', self::ADMIN_EMAIL, User::ROLE_ADMIN, $password, 150);
        $this->upsert('Олена Коваль', self::DEMO_USER_EMAIL, User::ROLE_USER, $password, 100);

        foreach (self::PARTICIPANTS as $name => $login) {
            $days = 12 + crc32($login) % 110;
            $this->upsert($name, $login.'@example.net', User::ROLE_USER, $password, $days);
        }
    }

    private function upsert(string $name, string $email, string $role, string $password, int $daysAgo): void
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->role = $role;

        if (! $user->exists) {
            $user->password = $password;
            $user->email_verified_at = now()->subDays($daysAgo);
            $user->created_at = now()->subDays($daysAgo)->setTime(9 + $daysAgo % 12, ($daysAgo * 7) % 60);
        }

        $user->save();
    }
}
