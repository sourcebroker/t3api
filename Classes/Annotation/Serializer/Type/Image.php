<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Annotation\Serializer\Type;

trigger_error(
    'Class `SourceBroker\T3api\Annotation\Serializer\Type\Image` is deprecated and will be removed in t3api 6.0, use `SourceBroker\T3api\Attribute\Serializer\Type\Image` instead.',
    E_USER_DEPRECATED
);

class_alias(\SourceBroker\T3api\Attribute\Serializer\Type\Image::class, Image::class);

// Declaration for class map generators and IDEs, the class itself is the alias above
if (false) {
    /**
     * @deprecated will be removed in t3api 6.0, use \SourceBroker\T3api\Attribute\Serializer\Type\Image instead
     */
    class Image extends \SourceBroker\T3api\Attribute\Serializer\Type\Image {}
}
