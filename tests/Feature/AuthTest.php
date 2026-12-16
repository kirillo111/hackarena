<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('реєструє учасника, хешує пароль і одразу входить', function () {
    $this->post('/register', [
        'name' => 'Тарас Шевчук',
        'email' => 'Taras@Example.COM',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ])->assertRedirect(route('dashboard'));

    $user = User::where('email', 'taras@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->role)->toBe(User::ROLE_USER)
        ->and($user->password)->not->toBe('secret123')
        ->and(Hash::check('secret123', $user->password))->toBeTrue();

    $this->assertAuthenticatedAs($user);
});

it('ігнорує спробу підставити роль адміністратора під час реєстрації', function () {
    $this->post('/register', [
        'name' => 'Хитрий Хакер',
        'email' => 'hacker@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
        'role' => 'admin',
    ]);

    expect(User::where('email', 'hacker@example.com')->value('role'))->toBe(User::ROLE_USER);
});

it('показує українські помилки валідації реєстрації та зберігає введене', function () {
    participant(['email' => 'busy@example.com']);

    $data = [
        'name' => 'О',
        'email' => 'BUSY@example.com',
        'password' => 'short',
        'password_confirmation' => 'other',
    ];

    $this->from('/register')->post('/register', $data)
        ->assertRedirect('/register')
        ->assertSessionHasErrors(['name', 'email', 'password'])
        ->assertSessionHasInput('name', 'О');

    $this->followingRedirects()->from('/register')->post('/register', $data)
        ->assertSee('Користувач з такою електронною поштою вже зареєстрований.')
        ->assertSee('щонайменше 2 символів')
        ->assertSee('value="О"', false);
});

it('входить і перенаправляє учасника в кабінет, а адміністратора — в адмінку', function () {
    participant(['email' => 'user@example.com']);
    User::factory()->admin()->create(['email' => 'boss@example.com']);

    $this->post('/login', ['email' => 'USER@example.com', 'password' => 'password'])->assertRedirect(route('dashboard'));
    $this->post('/logout');
    $this->post('/login', ['email' => 'boss@example.com', 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
});

it('дає однакову помилку для неіснуючої пошти й неправильного пароля', function () {
    participant(['email' => 'user@example.com']);

    $this->from('/login')->post('/login', ['email' => 'user@example.com', 'password' => 'wrong'])
        ->assertSessionHasErrors(['email' => 'Невірна електронна пошта або пароль.']);
    $this->from('/login')->post('/login', ['email' => 'ghost@example.com', 'password' => 'wrong'])
        ->assertSessionHasErrors(['email' => 'Невірна електронна пошта або пароль.']);

    $this->assertGuest();
});

it('блокує вхід після 5 невдалих спроб', function () {
    participant(['email' => 'user@example.com']);

    foreach (range(1, 5) as $attempt) {
        $this->post('/login', ['email' => 'user@example.com', 'password' => 'wrong']);
    }

    $this->post('/login', ['email' => 'user@example.com', 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
    expect(session('errors')->first('email'))->toContain('Забагато спроб');
});

it('виходить лише POST-запитом', function () {
    $this->actingAs(participant());

    $this->get('/logout')->assertMethodNotAllowed();
    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest();
});

it('повертає на сторінку події після входу через «Зареєструватися»', function () {
    $item = makeEvent();
    participant(['email' => 'user@example.com']);

    $this->get(route('login', ['back' => '/items/'.$item->id]))->assertOk();
    $this->post('/login', ['email' => 'user@example.com', 'password' => 'password'])
        ->assertRedirect(route('items.show', $item));
});

it('не приймає зовнішні адреси в параметрі back', function () {
    participant(['email' => 'user@example.com']);

    $this->get('/login?back=//evil.example.com');
    $this->post('/login', ['email' => 'user@example.com', 'password' => 'password'])
        ->assertRedirect(route('dashboard'));
});

it('не пускає авторизованого користувача на сторінки входу й реєстрації', function () {
    $this->actingAs(participant());

    $this->get('/login')->assertRedirect();
    $this->get('/register')->assertRedirect();
});
