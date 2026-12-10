<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model;

use SourceBroker\T3api\Attribute\Serializer\Groups;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class MissingGroupsAttributeBook extends AbstractEntity
{
    #[Groups]
    protected string $title = '';
}
