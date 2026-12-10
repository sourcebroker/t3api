<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
class ApiResource
{
    protected array $attributes;

    public function __construct(
        protected array $collectionOperations = [],
        protected array $itemOperations = [],
        array $attributes = [],
    ) {
        $this->attributes = array_merge(
            $GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['t3api']['pagination'] ?? [],
            $attributes
        );
    }

    public function getItemOperations(): array
    {
        return $this->itemOperations;
    }

    public function getCollectionOperations(): array
    {
        return $this->collectionOperations;
    }

    public function getAttributes(): array
    {
        return $this->attributes;
    }
}
