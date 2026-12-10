<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer;

/**
 * Classes without constructor in t3api 5.0 could be created without arguments and get values set afterwards.
 *
 * @todo Remove in t3api 6.0 together with default values of arguments with `#[Required]` constraint, which become
 *       required and not nullable then - the constraint is not needed for them anymore.
 */
trait ConstructorArgumentsDeprecationTrait
{
    protected function deprecateMissingConstructorArguments(int $numberOfArguments): void
    {
        if ($numberOfArguments === 0) {
            trigger_error(
                sprintf(
                    'Creating `%s` without constructor arguments is deprecated and will not be possible in t3api 6.0, pass the values to the constructor.',
                    static::class
                ),
                E_USER_DEPRECATED
            );
        }
    }
}
