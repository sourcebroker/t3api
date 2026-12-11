<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model;

use SourceBroker\T3api\Attribute\Serializer\MaxDepth;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class MissingMaxDepthBook extends AbstractEntity
{
    #[MaxDepth]
    protected ?Category $category = null;
}
