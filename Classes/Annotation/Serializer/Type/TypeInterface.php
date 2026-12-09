<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Annotation\Serializer\Type;

class_alias(\SourceBroker\T3api\Attribute\Serializer\Type\TypeInterface::class, TypeInterface::class);

// Declaration for class map generators and IDEs, the class itself is the alias above
if (false) {
    interface TypeInterface extends \SourceBroker\T3api\Attribute\Serializer\Type\TypeInterface {}
}
