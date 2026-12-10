<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Attribute;

use SourceBroker\T3api\Attribute\Constraint\ConstraintInterface;

/**
 * Constraint defined outside of t3api, used to check that new constraints need no change of the reader.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_PARAMETER)]
class NotBlank implements ConstraintInterface
{
    public function validate(mixed $value): ?string
    {
        return $value === '' ? 'must not be blank' : null;
    }
}
