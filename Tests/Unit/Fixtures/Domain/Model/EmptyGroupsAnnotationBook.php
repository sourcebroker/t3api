<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model;

use SourceBroker\T3api\Attribute\Serializer as Serializer;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class EmptyGroupsAnnotationBook extends AbstractEntity
{
    /**
     * @Serializer\Groups({})
     */
    protected string $title = '';
}
