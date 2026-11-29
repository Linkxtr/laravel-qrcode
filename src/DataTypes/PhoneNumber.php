<?php

declare(strict_types=1);

namespace Linkxtr\QrCode\DataTypes;

use Linkxtr\QrCode\Contracts\DataTypeInterface;
use Linkxtr\QrCode\DataTypes\Concerns\ValidatesPhoneNumbers;
use Stringable;

final readonly class PhoneNumber implements DataTypeInterface, Stringable
{
    use ValidatesPhoneNumbers;

    private const string PREFIX = 'tel:';

    private string $phoneNumber;

    public function __construct(string|int $phoneNumber)
    {
        $this->phoneNumber = $this->validatePhoneNumber((string) $phoneNumber);
    }

    public function __toString(): string
    {
        return self::PREFIX.$this->phoneNumber;
    }
}
