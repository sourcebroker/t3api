<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model;

use SourceBroker\T3api\Attribute\Serializer\Type\RecordUri;
use SourceBroker\T3api\Attribute\Serializer\VirtualProperty;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class MissingRecordUriVirtualPropertyBook extends AbstractEntity
{
    #[VirtualProperty]
    #[RecordUri]
    public function getDetailUri(): string
    {
        return '';
    }
}
