<?php

use App\Exceptions\ApplicationException;
use App\Models\Application;
use App\Models\Item;
use App\Services\ApplicationService;
use Illuminate\Database\UniqueConstraintViolationException;

it('контрольний приклад з методички: 20 місць, 15 заявок → 5 вільних, після подання 4', function () {
    $item = makeEvent(['capacity' => 20]);
    fillSeats($item, 15);
    $user = participant();

    $this->get(route('items.show', $item))->assertSeeText('5 з 20');

    $this->actingAs($user)->from(route('items.show', $item))
        ->post(route('applications.store', $item))
        ->assertRedirect(route('items.show', $item))
        ->assertSessionHas('success', fn ($m) => str_contains($m, 'Вільних місць залишилося: 4'));

    expect($item->freeSeats())->toBe(4);
    $this->actingAs($user)->get(route('items.show', $item))->assertSee('Ви зареєстровані');
});

it('відправляє гостя на вхід при спробі подати заявку', function () {
    $item = makeEvent();

    $this->post(route('applications.store', $item))->assertRedirect(route('login'));
    expect(Application::count())->toBe(0);
});

it('не дозволяє подати дві заявки на одну подію', function () {
    $item = makeEvent();
    $user = participant();

    $this->actingAs($user)->post(route('applications.store', $item));
    $this->actingAs($user)->post(route('applications.store', $item))
        ->assertSessionHas('error', 'Ви вже зареєстровані на цю подію.');

    expect(Application::count())->toBe(1);
});

it('не дозволяє подати заявку, коли місць немає', function () {
    $item = makeEvent(['capacity' => 2]);
    fillSeats($item, 2);

    $this->actingAs(participant())->post(route('applications.store', $item))
        ->assertSessionHas('error', 'На жаль, вільних місць не залишилося.');

    expect($item->activeApplications()->count())->toBe(2);
    $this->get(route('items.show', $item))->assertSee('Місць немає');
});

it('не дозволяє подати заявку на чернетку, архівну чи минулу подію', function (array $state) {
    $item = Item::factory()->create($state);

    $this->actingAs(participant())->post(route('applications.store', $item))->assertSessionHas('error');

    expect(Application::count())->toBe(0);
})->with([
    'чернетка' => [['status' => Item::STATUS_DRAFT]],
    'архів' => [['status' => Item::STATUS_ARCHIVED]],
    'минула' => [['starts_at' => now()->subHour()]],
]);

it('скасовує заявку й звільняє місце', function () {
    $item = makeEvent(['capacity' => 1]);
    $user = participant();

    $this->actingAs($user)->post(route('applications.store', $item));
    expect($item->isFull())->toBeTrue();

    $this->actingAs($user)->delete(route('applications.destroy', $item))->assertSessionHas('success');

    $application = Application::first();
    expect($application->status)->toBe(Application::STATUS_CANCELLED)
        ->and($application->cancelled_at)->not->toBeNull()
        ->and($item->freeSeats())->toBe(1);
});

it('відновлює ту саму заявку з тим самим квитком при повторному поданні', function () {
    $item = makeEvent();
    $user = participant();

    $this->actingAs($user)->post(route('applications.store', $item));
    $code = Application::first()->ticket_code;
    $this->actingAs($user)->delete(route('applications.destroy', $item));

    $this->actingAs($user)->post(route('applications.store', $item))
        ->assertSessionHas('success', fn ($m) => str_contains($m, 'Заявку відновлено'));

    expect(Application::count())->toBe(1)
        ->and(Application::first())->status->toBe('active')->ticket_code->toBe($code);
});

it('не скасовує чужу заявку і заявку на подію, що вже почалась', function () {
    $item = makeEvent();
    $owner = participant();
    $this->actingAs($owner)->post(route('applications.store', $item));

    $this->actingAs(participant())->delete(route('applications.destroy', $item))
        ->assertSessionHas('error', 'Активної заявки на цю подію не знайдено.');

    $item->update(['starts_at' => now()->subMinute()]);
    $this->actingAs($owner)->delete(route('applications.destroy', $item))->assertSessionHas('error');

    expect(Application::first()->status)->toBe('active');
});

it('генерує унікальний код квитка у форматі HA-XXXX-XXXX', function () {
    $application = Application::factory()->create();

    expect($application->ticket_code)->toMatch('/^HA-[A-HJ-NP-Z2-9]{4}-[A-HJ-NP-Z2-9]{4}$/');
});

it('сервіс не перевищує місткість при послідовних заявках', function () {
    $item = makeEvent(['capacity' => 3]);
    $service = app(ApplicationService::class);
    $results = ['ok' => 0, 'fail' => 0];

    foreach (range(1, 6) as $i) {
        try {
            $service->apply(participant(), $item);
            $results['ok']++;
        } catch (ApplicationException) {
            $results['fail']++;
        }
    }

    expect($results)->toBe(['ok' => 3, 'fail' => 3])
        ->and($item->activeApplications()->count())->toBe(3);
});

it('блокує подвійне подання на рівні бази (UNIQUE user_id + item_id)', function () {
    $application = Application::factory()->create();

    expect(fn () => Application::factory()->create([
        'user_id' => $application->user_id,
        'item_id' => $application->item_id,
    ]))->toThrow(UniqueConstraintViolationException::class);
});
