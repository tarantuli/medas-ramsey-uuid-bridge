<?php

declare(strict_types=1);

namespace Medas\RamseyUuidBridge;

use Medas\Core\{Attributes\ObjectToArrayHandler, Interfaces\Uuid as MedasUuidInterface};

// Kept as its 16 bytes. An id read from storage is only compared, stored and written
// out, so it never needs a Ramsey object, whose construction parses and validates its
// fields every time. Ramsey only generates new ones (see UuidProvider::create()).
#[ObjectToArrayHandler(UuidProvider::class)]
readonly class Uuid implements MedasUuidInterface
{
    private const int BYTE_LENGTH = 16;

    public function __construct(
        private string $bytes,
    )
    {
        if (strlen($bytes) !== self::BYTE_LENGTH) {
            throw new Exceptions\InvalidBytesGiven($bytes);
        }
    }

    // The canonical form, as Ramsey writes it: lowercase, hyphens after 8, 12, 16 and 20 digits
    public function __toString(): string
    {
        $hex = bin2hex($this->bytes);

        return substr($hex, 0, 8)
            . '-'
            . substr($hex, 8, 4)
            . '-'
            . substr($hex, 12, 4)
            . '-'
            . substr($hex, 16, 4)
            . '-'
            . substr($hex, 20);
    }

    public function jsonSerialize(): string
    {
        return (string) $this;
    }

    public function toBytes(): string
    {
        return $this->bytes;
    }
}
