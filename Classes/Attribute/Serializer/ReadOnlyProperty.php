<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer;

/**
 * @Annotation
 * @NamedArgumentConstructor
 * @Target({"PROPERTY"})
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class ReadOnlyProperty
{
    public function __construct(
        public bool $readOnly = true,
    ) {}
}
