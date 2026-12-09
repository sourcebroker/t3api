<?php

declare(strict_types=1);

namespace T3apiTests\FunctionalTest\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * Configured in `Configuration/T3api/Resources/Article.yaml`.
 */
class Article extends AbstractEntity
{
    protected string $title = '';

    /**
     * Typed and not initialized on purpose - such properties are not returned by `_getProperties()`.
     */
    protected ?\DateTime $crdate;

    /**
     * Typed, not initialized and not nullable on purpose - getter fails when value is not set.
     */
    protected \DateTime $tstamp;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getCrdate(): ?\DateTime
    {
        return $this->crdate;
    }

    public function getTstamp(): \DateTime
    {
        return $this->tstamp;
    }
}
