<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer;

/**
 * @Annotation
 * @NamedArgumentConstructor
 * @Target({"METHOD"})
 */
#[\Attribute(\Attribute::TARGET_METHOD)]
class VirtualProperty
{
    public function __construct(
        public ?string $name = null,
    ) {}
}
