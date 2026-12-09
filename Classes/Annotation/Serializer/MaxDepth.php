<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Annotation\Serializer;

trigger_error(
    'Class `SourceBroker\T3api\Annotation\Serializer\MaxDepth` is deprecated and will be removed in t3api 6.0, use `SourceBroker\T3api\Attribute\Serializer\MaxDepth` instead.',
    E_USER_DEPRECATED
);

class_alias(\SourceBroker\T3api\Attribute\Serializer\MaxDepth::class, MaxDepth::class);

// Declaration for class map generators and IDEs, the class itself is the alias above
if (false) {
    /**
     * @deprecated will be removed in t3api 6.0, use \SourceBroker\T3api\Attribute\Serializer\MaxDepth instead
     */
    class MaxDepth extends \SourceBroker\T3api\Attribute\Serializer\MaxDepth {}
}
