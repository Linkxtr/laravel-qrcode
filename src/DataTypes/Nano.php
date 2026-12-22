<?php

declare(strict_types=1);

namespace Linkxtr\QrCode\DataTypes;

use Linkxtr\QrCode\Contracts\DataTypeInterface;
use Linkxtr\QrCode\Exceptions\DataTypes\InvalidNanoArgumentException;
use Stringable;

/**
 * Nano (XNO) payment request, as defined by the Nano URI standard:
 * nano:<address>[?amount=<raw>][&label=<label>][&message=<message>].
 *
 * @see https://docs.nano.org/integration-guides/the-basics/#uri-and-qr-code-standards
 */
final readonly class Nano implements DataTypeInterface, Stringable
{
    private const string PREFIX = 'nano:';

    /**
     * A Nano account: the "nano_" (or legacy "xrb_") prefix and 60 characters of Nano's base32 alphabet.
     */
    private const string ADDRESS_PATTERN = '/^(nano|xrb)_[13][13-9a-km-uw-z]{59}$/';

    private string $address;

    private string $amount;

    /**
     * @param  int|string|null  $amount  Amount in raw, the integer unit the Nano URI standard uses (1 XNO = 10^30 raw).
     */
    public function __construct(
        string $address,
        int|string|null $amount = null,
        private ?string $label = null,
        private ?string $message = null
    ) {
        $address = trim($address);
        if (preg_match(self::ADDRESS_PATTERN, $address) !== 1) {
            throw InvalidNanoArgumentException::invalidAddress($address);
        }

        $amountStr = $amount === null ? '' : (string) $amount;
        if ($amount !== null && preg_match('/\A[0-9]+\z/', $amountStr) !== 1) {
            throw InvalidNanoArgumentException::invalidAmount($amountStr);
        }

        $this->address = $address;
        $this->amount = $amountStr;
    }

    public function __toString(): string
    {
        $params = [];

        if ($this->amount !== '') {
            $params['amount'] = $this->amount;
        }

        if ($this->label !== null) {
            $params['label'] = $this->label;
        }

        if ($this->message !== null) {
            $params['message'] = $this->message;
        }

        if ($params === []) {
            return self::PREFIX.$this->address;
        }

        return self::PREFIX.$this->address.'?'.http_build_query($params, encoding_type: PHP_QUERY_RFC3986);
    }
}
