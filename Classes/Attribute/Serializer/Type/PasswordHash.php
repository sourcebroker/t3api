<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer\Type;

use SourceBroker\T3api\Serializer\Handler\PasswordHashHandler;

/**
 * @Annotation
 * @NamedArgumentConstructor
 * @Target({"PROPERTY"})
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class PasswordHash implements TypeInterface
{
    /**
     * @param bool $serialize Return stored password hash on serialization. By default `null` is returned.
     */
    public function __construct(
        public bool $serialize = false,
    ) {}

    public function getParams(): array
    {
        return $this->serialize ? [PasswordHashHandler::PARAM_SERIALIZE] : [];
    }

    public function getName(): string
    {
        return PasswordHashHandler::TYPE;
    }
}
