<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model;

use SourceBroker\T3api\Attribute\ApiResource;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * @ApiResource
 */
#[ApiResource]
class DoubleConfiguredBook extends AbstractEntity
{
    protected string $title = '';
}
