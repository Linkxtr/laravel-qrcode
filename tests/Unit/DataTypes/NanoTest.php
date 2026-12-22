<?php

declare(strict_types=1);

use Linkxtr\QrCode\DataTypes\Nano;
use Linkxtr\QrCode\Exceptions\DataTypes\InvalidNanoArgumentException;

covers(Nano::class);

const NANO_ADDRESS = 'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3';

test('it throws exception if address is missing', function (): void {
    expect(fn (): Nano => new Nano)
        ->toThrow(ArgumentCountError::class);
});

test('it throws exception if address is not a string', function (): void {
    expect(fn (): Nano => new Nano([NANO_ADDRESS]))
        ->toThrow(TypeError::class);
});

test('it generates a nano uri with only the address', function (): void {
    expect((string) new Nano(NANO_ADDRESS))->toBe('nano:'.NANO_ADDRESS);
});

test('it trims the address', function (): void {
    expect((string) new Nano('  '.NANO_ADDRESS.'  '))->toBe('nano:'.NANO_ADDRESS);
});

test('it accepts the legacy xrb_ prefix', function (): void {
    $address = 'xrb_1111111111111111111111111111111111111111111111111111hifc8npp';

    expect((string) new Nano($address))->toBe('nano:'.$address);
});

test('it rejects addresses that are not nano accounts', function (string $address): void {
    expect(fn (): Nano => new Nano($address))
        ->toThrow(InvalidNanoArgumentException::class, 'Nano address must be a valid nano_ or xrb_ account. Provided value: '.trim($address));
})->with([
    'empty' => [''],
    'whitespace' => ['   '],
    'bitcoin address' => ['1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa'],
    'unknown prefix' => ['xno_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3'],
    'one character short' => ['nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuoh3'],
    'one character long' => ['nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr33'],
    'character outside the alphabet' => ['nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohl3'],
    'first character not 1 or 3' => ['nano_4t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3'],
    'upper case' => ['NANO_3T6K35GI95XU6TERGT6P69CK76OGMITSA8MNIJTPXM9FKCM736XTONCUOHR3'],
    'text around the address' => ['pay nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3 now'],
]);

test('it appends the amount in raw', function (): void {
    expect((string) new Nano(NANO_ADDRESS, '1000000000000000000000000000000'))
        ->toBe('nano:'.NANO_ADDRESS.'?amount=1000000000000000000000000000000');

    expect((string) new Nano(NANO_ADDRESS, 1000))
        ->toBe('nano:'.NANO_ADDRESS.'?amount=1000');

    expect((string) new Nano(NANO_ADDRESS, 0))
        ->toBe('nano:'.NANO_ADDRESS.'?amount=0');
});

test('it rejects amounts that are not whole numbers of raw', function (int|string $amount): void {
    expect(fn (): Nano => new Nano(NANO_ADDRESS, $amount))
        ->toThrow(InvalidNanoArgumentException::class, 'Nano amount must be a non-negative whole number of raw. Provided value: '.$amount);
})->with([
    'negative integer' => [-1],
    'negative string' => ['-1'],
    'decimal' => ['0.5'],
    'scientific notation' => ['1e30'],
    'empty string' => [''],
    'text' => ['ten'],
    'digits with text around them' => ['a10b'],
    'trailing newline' => ["10\n"],
]);

test('it rejects float amounts', function (): void {
    expect(fn (): Nano => new Nano(NANO_ADDRESS, 1.5))
        ->toThrow(TypeError::class);
});

test('it appends label and message with RFC3986 encoding', function (): void {
    $nano = new Nano(NANO_ADDRESS, '10', label: 'Developers Fund', message: 'Donate Now');

    expect((string) $nano)->toBe('nano:'.NANO_ADDRESS.'?amount=10&label=Developers%20Fund&message=Donate%20Now');
});

test('it appends a label or a message without an amount', function (): void {
    expect((string) new Nano(NANO_ADDRESS, label: 'Developers Fund Address'))
        ->toBe('nano:'.NANO_ADDRESS.'?label=Developers%20Fund%20Address');

    expect((string) new Nano(NANO_ADDRESS, message: 'Thanks!'))
        ->toBe('nano:'.NANO_ADDRESS.'?message=Thanks%21');
});
