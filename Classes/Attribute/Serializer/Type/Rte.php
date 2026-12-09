<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer\Type;

use SourceBroker\T3api\Serializer\Handler\RteHandler;

/**
 * @Annotation
 * @Target({"PROPERTY", "METHOD"})
 */
#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
class Rte implements TypeInterface
{
    public function getParams(): array
    {
        return [];
    }

    public function getName(): string
    {
        return RteHandler::TYPE;
    }
}
