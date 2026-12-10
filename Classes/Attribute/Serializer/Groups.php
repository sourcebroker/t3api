<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer;

/**
 * @Annotation
 * @NamedArgumentConstructor
 * @Target({"PROPERTY", "METHOD"})
 */
#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
class Groups
{
    /**
     * @param array<string> $groups
     */
    public function __construct(
        public array $groups = [],
    ) {}
}
