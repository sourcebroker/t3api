<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model;

use SourceBroker\T3api\Annotation\ApiResource;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

#[ApiResource(attributes: ['cache' => ['lifetime' => 60]])]
class LegacyNamespaceAttributeBook extends AbstractEntity
{
    protected string $title = '';
}
