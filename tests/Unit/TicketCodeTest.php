<?php

use App\Models\Application;

it('приводить введений вручну код квитка до стандартного вигляду', function (string $input, string $expected) {
    expect(Application::normalizeTicketCode($input))->toBe($expected);
})->with([
    'стандартний' => ['HA-NB6S-G85B', 'HA-NB6S-G85B'],
    'малими без дефісів' => ['hanb6sg85b', 'HA-NB6S-G85B'],
    'з пробілами' => ['ha nb6s g85b', 'HA-NB6S-G85B'],
    'без префікса' => ['NB6S-G85B', 'HA-NB6S-G85B'],
    'неповний код' => ['abc', 'ABC'],
]);

it('не використовує в кодах квитків символи, які легко сплутати', function () {
    foreach (['0', 'O', '1', 'I'] as $ambiguous) {
        expect(Application::TICKET_ALPHABET)->not->toContain($ambiguous);
    }
});
