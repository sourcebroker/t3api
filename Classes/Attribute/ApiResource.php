<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute;

use Doctrine\Common\Annotations\Annotation\Attribute;
use Doctrine\Common\Annotations\Annotation\Attributes;

/**
 * Used as PHP attribute or as annotation. Annotation passes all values as `$values` array.
 *
 * @Annotation
 * @Target({"CLASS"})
 * @Attributes(
 *     @Attribute("collectionOperations", type="array"),
 *     @Attribute("itemOperations", type="array"),
 *     @Attribute("attributes", type="array"),
 * )
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class ApiResource
{
    protected array $itemOperations = [];

    protected array $collectionOperations = [];

    protected array $attributes = [];

    public function __construct(
        array $values = [],
        ?array $collectionOperations = null,
        ?array $itemOperations = null,
        ?array $attributes = null,
    ) {
        $this->itemOperations = $itemOperations ?? $values['itemOperations'] ?? $this->itemOperations;
        $this->collectionOperations = $collectionOperations ?? $values['collectionOperations'] ?? $this->collectionOperations;
        $this->attributes = array_merge(
            $GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['t3api']['pagination'] ?? [],
            $attributes ?? $values['attributes'] ?? []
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
