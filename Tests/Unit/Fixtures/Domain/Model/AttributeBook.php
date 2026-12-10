<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model;

use SourceBroker\T3api\Attribute\ApiFilter;
use SourceBroker\T3api\Attribute\ApiResource;
use SourceBroker\T3api\Attribute\ORM\Cascade;
use SourceBroker\T3api\Filter\OrderFilter;
use SourceBroker\T3api\Filter\SearchFilter;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

#[ApiResource(attributes: ['cache' => ['lifetime' => 3600]])]
#[ApiFilter(SearchFilter::class, properties: ['title' => 'partial'])]
#[ApiFilter(OrderFilter::class, properties: ['title'])]
class AttributeBook extends AbstractEntity
{
    protected string $title = '';

    #[Cascade('persist')]
    protected ?Tag $tag = null;

    #[Cascade('persist')]
    protected ?Category $category = null;
}
