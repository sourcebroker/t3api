<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Annotation\ORM;

class_alias(\SourceBroker\T3api\Attribute\ORM\Cascade::class, Cascade::class);

// Declaration for class map generators and IDEs, the class itself is the alias above
if (false) {
    class Cascade extends \SourceBroker\T3api\Attribute\ORM\Cascade {}
}
