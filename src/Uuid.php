<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */
declare(strict_types=1);

namespace Medas\RamseyUuidBridge;

use Medas\Core\{Attributes\ObjectToArrayHandler, Interfaces\Uuid as MedasUuidInterface};

/**
 * A UUID, kept as its 16 bytes. An id from a database is mostly compared, stored and printed, and none of that needs an
 * object of `ramsey/uuid`, which takes more time to create.
 *
 * @assumes The bytes are a real UUID. Only their number is checked, so any 16 bytes are accepted.
 * @see UuidProvider
 */
#[ObjectToArrayHandler(UuidProvider::class)]
readonly class Uuid implements MedasUuidInterface
{
    private const int BYTE_LENGTH = 16;

    /**
     * @throws Exceptions\InvalidBytesGiven When there aren't exactly 16 bytes.
     */
    public function __construct(
        private string $bytes,
    )
    {
        if (strlen($bytes) !== self::BYTE_LENGTH) {
            throw new Exceptions\InvalidBytesGiven($bytes);
        }
    }

    /** Returns the usual form, in lower case and with hyphens. */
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
