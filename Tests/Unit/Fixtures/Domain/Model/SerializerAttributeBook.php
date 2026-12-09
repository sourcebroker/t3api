<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model;

use SourceBroker\T3api\Annotation\Serializer\Type\Typolink;
use SourceBroker\T3api\Attribute\Serializer as Serializer;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * Same serializer configuration as `SerializerAnnotationBook`, declared with attributes.
 * `Typolink` uses the class name of old `Annotation` namespace.
 */
class SerializerAttributeBook extends AbstractEntity
{
    #[Serializer\Groups(['api_book', 'api_book_list'])]
    #[Serializer\SerializedName('bookTitle')]
    #[Serializer\MaxDepth(2)]
    protected string $title = '';

    #[Serializer\Exclude(if: "context.getAttribute('hide') == true")]
    protected string $isbn = '';

    #[Serializer\ReadOnlyProperty]
    #[Serializer\Type\Rte]
    protected string $description = '';

    #[Serializer\Type\Image(width: '800c', height: '600', cropVariant: 'default')]
    protected ?FileReference $cover = null;

    #[Typolink]
    protected string $link = '';

    #[Serializer\Type\PasswordHash(serialize: true)]
    protected string $password = '';

    #[Serializer\Type\CurrentFeUser(Person::class)]
    protected ?Person $owner = null;

    #[Serializer\VirtualProperty('detailUri')]
    #[Serializer\Type\RecordUri('tx_example_book')]
    #[Serializer\Groups(['api_book'])]
    public function getDetailUri(): string
    {
        return '';
    }

    #[Serializer\VirtualProperty]
    public function isAvailable(): bool
    {
        return true;
    }
}
