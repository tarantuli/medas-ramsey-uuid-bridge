<?php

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
