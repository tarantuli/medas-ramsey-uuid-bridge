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

#[Service]
class UuidProvider implements UuidProviderInterface, ObjectToArrayHandler
{
    public function create(): UuidInterface
    {
        return new Uuid(RamseyUuid::uuid7()->getBytes());
    }

    public function fromBytes(string $bytes): UuidInterface
    {
        return new Uuid($bytes);
    }

    // As lenient as Ramsey's own parsing: any case, with or without hyphens, braces or a
    // urn:uuid: prefix, as long as 32 hexadecimal digits remain. Version and variant are
    // not checked, as Ramsey does not check them either.
    public function fromString(string $string): UuidInterface
    {
        $hex = str_ireplace(['urn:', 'uuid:', '{', '}', '-'], '', $string);

        if (strlen($hex) !== 32 || !ctype_xdigit($hex)) {
            throw new Exceptions\InvalidStringGiven($string);
        }

        return new Uuid(hex2bin($hex));
    }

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
