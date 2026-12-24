<?php

namespace EonFoundry\FedEx;

/**
 * Base of the enumerations. The constants carry the plain string values.
 */
abstract class AbstractSimpleType
{
    /** @var string */
    protected $value;

    public function __construct(string $value)
    {
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
