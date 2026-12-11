<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
class MaxDepth
{
    public function __construct(
        public int $depth,
    ) {}
}
