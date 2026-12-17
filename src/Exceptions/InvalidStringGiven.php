<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */
declare(strict_types=1);

namespace Medas\RamseyUuidBridge\Exceptions;

use Medas\Core\Exceptions\BaseException;

class InvalidStringGiven extends BaseException
{
    private \Throwable|null $previous;

    public function __construct(string $string, \Throwable|null $previous = null)
    {
        $this->previous = $previous;

        parent::__construct($string);
    }

    public function pattern(): string
    {
        return 'Invalid string given: %s';
    }

    public function previous(): \Throwable|null
    {
        return $this->previous;
    }
}
