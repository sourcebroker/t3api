<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_PARAMETER)]
class Required implements ConstraintInterface
{
    public function validate(mixed $value): ?string
    {
        return $value === null ? 'requires a value' : null;
    }
}
