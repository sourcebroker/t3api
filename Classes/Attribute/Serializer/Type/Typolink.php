<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer\Type;

use SourceBroker\T3api\Serializer\Handler\TypolinkHandler;

/**
 * @Annotation
 * @Target({"PROPERTY", "METHOD"})
 */
#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
class Typolink implements TypeInterface
{
    public function getParams(): array
    {
        return [];
    }

    public function getName(): string
    {
        return TypolinkHandler::TYPE;
    }
}
