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

use Medas\Core\{
    Attributes\Service,
    Interfaces\ObjectToArrayHandler,
    Interfaces\Uuid as UuidInterface,
    Interfaces\UuidProvider as UuidProviderInterface
};
use Ramsey\Uuid\Uuid as RamseyUuid;

/**
 * The default `UuidProvider`. New UUIDs are of version 7, which start with the time they were made. So they sort in the
 * order in which they were created, and new rows go at the end of an index.
 *
 * `ramsey/uuid` only generates the new ones.
 *
 * @assumes It's fine for others to see when something was created, since that can be read from its id.
 * @notFor Secrets, such as a token in a link. Part of the UUID can be guessed.
 */
#[Service]
class UuidProvider implements UuidProviderInterface, ObjectToArrayHandler
{
    /** Returns a new UUID of version 7. */
    public function create(): UuidInterface
    {
        return new Uuid(RamseyUuid::uuid7()->getBytes());
    }

    /**
     * @throws Exceptions\InvalidBytesGiven When there aren't exactly 16 bytes.
     */
    public function fromBytes(string $bytes): UuidInterface
    {
        return new Uuid($bytes);
    }

    /**
     * Accepts the same forms as `ramsey/uuid`: upper or lower case, with or without hyphens, in braces or with
     * `urn:uuid:` in front. The version isn't checked.
     *
     * @throws Exceptions\InvalidStringGiven When there aren't exactly 32 hexadecimal digits in it.
     */
    public function fromString(string $string): UuidInterface
    {
        $hex = str_ireplace(['urn:', 'uuid:', '{', '}', '-'], '', $string);

        if (strlen($hex) !== 32 || !ctype_xdigit($hex)) {
            throw new Exceptions\InvalidStringGiven($string);
        }

        return new Uuid(hex2bin($hex));
    }

    /** @return array{string} The 16 bytes as the only item */
    public function toArray(object $value): array
    {
        /** @var Uuid $value */
        return [$value->toBytes()];
    }

    public function toObject(array $value): object
    {
        return $this->fromBytes($value[0]);
    }
}
