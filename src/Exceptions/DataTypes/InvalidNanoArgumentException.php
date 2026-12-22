<?php

declare(strict_types=1);

namespace Linkxtr\QrCode\Exceptions\DataTypes;

use Linkxtr\QrCode\Exceptions\InvalidDataTypeArgumentException;

final class InvalidNanoArgumentException extends InvalidDataTypeArgumentException
{
    public static function invalidAddress(string $address): self
    {
        $exception = new self(sprintf('Nano address must be a valid nano_ or xrb_ account. Provided value: %s', $address));
        $exception->errorCode = 'INVALID_NANO_ADDRESS';
        $exception->helperMessage = 'A Nano address starts with nano_ (or the legacy xrb_), followed by 60 lowercase characters of the Nano base32 alphabet.';

        return $exception;
    }

    public static function invalidAmount(string $amount): self
    {
        $exception = new self(sprintf('Nano amount must be a non-negative whole number of raw. Provided value: %s', $amount));
        $exception->errorCode = 'INVALID_NANO_AMOUNT';
        $exception->helperMessage = 'Nano URI amounts are given in raw (1 XNO = 10^30 raw). Pass large amounts as digit strings, as they exceed PHP integers.';

        return $exception;
    }
}
