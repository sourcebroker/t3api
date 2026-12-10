<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Constraint;

/**
 * Constraint of a property of configuration class, checked when the configuration is read.
 */
interface ConstraintInterface
{
    /**
     * @return string|null Error message, `null` when the value is valid
     */
    public function validate(mixed $value): ?string;
}
