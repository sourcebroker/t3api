<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer\Type;

use SourceBroker\T3api\Serializer\Handler\ImageHandler;

/**
 * @Annotation
 * @NamedArgumentConstructor
 * @Target({"PROPERTY", "METHOD"})
 */
#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
class Image implements TypeInterface
{
    public function __construct(
        public mixed $width = null,
        public mixed $height = null,
        public mixed $maxWidth = null,
        public mixed $maxHeight = null,
        public ?string $cropVariant = null,
    ) {}

    public function getParams(): array
    {
        return [$this->width, $this->height, $this->maxWidth, $this->maxHeight, $this->cropVariant];
    }

    public function getName(): string
    {
        return ImageHandler::TYPE;
    }
}
