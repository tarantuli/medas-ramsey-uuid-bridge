<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */
declare(strict_types=1);

namespace Medas\RamseyUuidBridgeTest\Functional;

use Medas\Core\Interfaces\Uuid;
use Medas\RamseyUuidBridge\{
    Exceptions\InvalidBytesGiven,
    Exceptions\InvalidStringGiven,
    UuidProvider
};
use PHPUnit\Framework\{Attributes\DataProvider, TestCase};

class UuidProviderTest extends TestCase
{
    private const string HEX = '019f66d4e5f67abc8def0123456700aa';
    private const string CANONICAL = '019f66d4-e5f6-7abc-8def-0123456700aa';

    public static function acceptedStrings(): array
    {
        return [
            'canonical' => [self::CANONICAL],
            'uppercase' => [strtoupper(self::CANONICAL)],
            'without hyphens' => [self::HEX],
            'in braces' => ['{' . self::CANONICAL . '}'],
            'as a urn' => ['urn:uuid:' . self::CANONICAL],
        ];
    }

    public static function refusedStrings(): array
    {
        return [
            'empty' => [''],
            'one digit short' => [substr(self::HEX, 1)],
            'one digit too many' => [self::HEX . '0'],
            'not hexadecimal' => ['019f66d4-e5f6-7abc-8def-0123456700ag'],
        ];
    }

    public function testProvider(): void
    {
        $uuid = service(UuidProvider::class)->create();

        self::assertInstanceOf(Uuid::class, $uuid);
    }

    public function testFromBytes(): void
    {
        $uuid = service(UuidProvider::class)->create();
        $bytes = $uuid->toBytes();

        self::assertInstanceOf(Uuid::class, service(UuidProvider::class)->fromBytes($bytes));
    }

    public function testFromString(): void
    {
        $uuid = service(UuidProvider::class)->create();
        $string = (string) $uuid;

        self::assertSame($string, (string) service(UuidProvider::class)->fromString($string));
    }

    public function testAUuidIsWrittenInTheCanonicalForm(): void
    {
        $uuid = service(UuidProvider::class)->fromBytes(hex2bin(self::HEX));

        self::assertSame(self::CANONICAL, (string) $uuid);
        self::assertSame('"' . self::CANONICAL . '"', json_encode($uuid));
        self::assertSame(hex2bin(self::HEX), $uuid->toBytes());
    }

    // The forms Ramsey's own parsing accepts
    #[DataProvider('acceptedStrings')]
    public function testFromStringAcceptsWhatRamseyAccepts(string $string): void
    {
        self::assertSame(
            self::CANONICAL,
            (string) service(UuidProvider::class)->fromString($string)
        );
    }

    #[DataProvider('refusedStrings')]
    public function testFromStringRefusesAnythingElse(string $string): void
    {
        $this->expectException(InvalidStringGiven::class);

        service(UuidProvider::class)->fromString($string);
    }

    public function testFromBytesRefusesAnythingButSixteenBytes(): void
    {
        $this->expectException(InvalidBytesGiven::class);

        service(UuidProvider::class)->fromBytes('too short');
    }

    public function testCreateGivesAVersion7Uuid(): void
    {
        self::assertSame('7', ((string) service(UuidProvider::class)->create())[14]);
    }
}
