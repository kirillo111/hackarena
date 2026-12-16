<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * Заявки розподіляються детерміновано (через crc32), тому кожен запуск дає
 * той самий результат, а повторний запуск нічого не дублює.
 */
class ApplicationSeeder extends Seeder
{
    /** Заявки демо-учасниці Олени Коваль: назва події => статус. */
    private const DEMO_USER = [
        'SQL Injection: від основ до обходу WAF' => Application::STATUS_ACTIVE,
        'OSINT: розслідування за відкритими джерелами' => Application::STATUS_ACTIVE,
        'Wireshark на практиці' => Application::STATUS_ACTIVE,
        'Intro to CTF: перший прапор' => Application::STATUS_ACTIVE,
        'Enigma: класична та сучасна криптографія' => Application::STATUS_CANCELLED,
    ];

    public function run(): void
    {
        $demo = User::where('email', UserSeeder::DEMO_USER_EMAIL)->firstOrFail();
        $participants = User::where('role', User::ROLE_USER)->whereKeyNot($demo->id)->orderBy('id')->get();
        $items = Item::whereIn('title', array_column(ItemSeeder::EVENTS, 'title'))->get()->keyBy('title');

        foreach (ItemSeeder::EVENTS as $event) {
            $item = $items[$event['title']];
            $demoStatus = self::DEMO_USER[$event['title']] ?? null;

            $active = $event['active'] - ($demoStatus === Application::STATUS_ACTIVE ? 1 : 0);
            $cancelled = $event['cancelled'] - ($demoStatus === Application::STATUS_CANCELLED ? 1 : 0);

            // Стабільний «випадковий» порядок учасників для кожної події
            $ordered = $participants->sortBy(fn (User $u) => crc32($event['title'].'|'.$u->email))->values();

            $plan = $ordered->take($active)->map(fn ($u) => [$u, Application::STATUS_ACTIVE])
                ->concat($ordered->slice($active, $cancelled)->map(fn ($u) => [$u, Application::STATUS_CANCELLED]));

            if ($demoStatus) {
                $plan->push([$demo, $demoStatus]);
            }

            $this->createApplications($item, $plan);
        }
    }

    /**
     * @param  Collection<int, array{0: User, 1: string}>  $plan
     */
    private function createApplications(Item $item, Collection $plan): void
    {
        $now = CarbonImmutable::now();
        $windowStart = $now->subWeeks(11)->startOfWeek();
        $windowEnd = CarbonImmutable::parse(min($now, $item->starts_at->copy()->subHours(6)));

        foreach ($plan as [$user, $status]) {
            $exists = Application::where('user_id', $user->id)->where('item_id', $item->id)->exists();

            if ($exists) {
                continue;
            }

            // Більше заявок ближче до сьогодні — як у реальному житті
            $hash = crc32($user->email.'#'.$item->title);
            $share = sqrt(($hash % 10_000) / 10_000);
            $createdAt = $windowStart->addSeconds((int) ($windowStart->diffInSeconds($windowEnd) * $share));

            $application = new Application;
            $application->user_id = $user->id;
            $application->item_id = $item->id;
            $application->status = $status;
            $application->ticket_code = Application::generateTicketCode();
            $application->created_at = $createdAt;
            $application->updated_at = $createdAt;

            if ($status === Application::STATUS_CANCELLED) {
                $cancelledAt = $createdAt->addHours(6 + $hash % 72);
                $application->cancelled_at = $cancelledAt->min($now);
                $application->updated_at = $application->cancelled_at;
            }

            $application->save();
        }
    }
}
