<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer\Type;

use SourceBroker\T3api\Serializer\Handler\CurrentFeUserHandler;

/**
 * @Annotation
 * @NamedArgumentConstructor
 * @Target({"PROPERTY"})
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class CurrentFeUser implements TypeInterface
{
    protected string $feUserClass;

    /**
     * @param array|string $feUserClass Array with class in `value` is deprecated, will be removed in t3api 6.0
     */
    public function __construct(array|string $feUserClass = '')
    {
        if (is_array($feUserClass)) {
            trigger_error(
                sprintf(
                    'Passing an array to `%s::__construct()` is deprecated and will be removed in t3api 6.0, pass the class name instead.',
                    self::class
                ),
                E_USER_DEPRECATED
            );
            $feUserClass = $feUserClass['value'] ?? '';
        }

        if (!is_string($feUserClass) || $feUserClass === '') {
            throw new \InvalidArgumentException(
                sprintf(
                    '`%s` Annotation needs a value representing the fe user class.',
                    self::class
                ),
                1609190297409
            );
        }

        if (!class_exists($feUserClass)) {
            throw new \InvalidArgumentException(
                sprintf(
                    'Class `%s` which should represent the fe user for `%s` does not exist.',
                    $feUserClass,
                    self::class
                ),
                1609190501468
            );
        }

        $this->feUserClass = $feUserClass;
    }

    public function getParams(): array
    {
        return [$this->feUserClass];
    }

    public function getName(): string
    {
        return CurrentFeUserHandler::TYPE;
    }
}
