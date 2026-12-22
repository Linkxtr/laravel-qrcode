<?php

declare(strict_types=1);

use Linkxtr\QrCode\Exceptions\DataTypes\InvalidNanoArgumentException;

covers(InvalidNanoArgumentException::class);

test('invalidAddress sets correct error code and message', function (): void {
    $invalidNanoArgumentException = InvalidNanoArgumentException::invalidAddress('nano_invalid');

    expect($invalidNanoArgumentException)->toBeInstanceOf(InvalidNanoArgumentException::class)
        ->and($invalidNanoArgumentException->getMessage())->toBe('Nano address must be a valid nano_ or xrb_ account. Provided value: nano_invalid')
        ->and($invalidNanoArgumentException->getErrorCode())->toBe('INVALID_NANO_ADDRESS')
        ->and($invalidNanoArgumentException->getHelperMessage())->toBe('A Nano address starts with nano_ (or the legacy xrb_), followed by 60 lowercase characters of the Nano base32 alphabet.');
});

test('invalidAmount sets correct error code and message', function (): void {
    $invalidNanoArgumentException = InvalidNanoArgumentException::invalidAmount('0.5');

    expect($invalidNanoArgumentException)->toBeInstanceOf(InvalidNanoArgumentException::class)
        ->and($invalidNanoArgumentException->getMessage())->toBe('Nano amount must be a non-negative whole number of raw. Provided value: 0.5')
        ->and($invalidNanoArgumentException->getErrorCode())->toBe('INVALID_NANO_AMOUNT')
        ->and($invalidNanoArgumentException->getHelperMessage())->toBe('Nano URI amounts are given in raw (1 XNO = 10^30 raw). Pass large amounts as digit strings, as they exceed PHP integers.');
});
