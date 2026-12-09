<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Annotation\Serializer;

class_alias(\SourceBroker\T3api\Attribute\Serializer\SerializedName::class, SerializedName::class);

// Declaration for class map generators and IDEs, the class itself is the alias above
if (false) {
    class SerializedName extends \SourceBroker\T3api\Attribute\Serializer\SerializedName {}
}
