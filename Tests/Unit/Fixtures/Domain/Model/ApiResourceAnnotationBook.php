<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model;

use SourceBroker\T3api\Annotation as T3api;
use SourceBroker\T3api\Filter\DistanceFilter;
use SourceBroker\T3api\Filter\OrderFilter;
use SourceBroker\T3api\Filter\SearchFilter;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * Same resource configuration as `ApiResourceAttributeBook`, declared with annotations.
 *
 * @T3api\ApiResource(
 *     collectionOperations={
 *         "get": {
 *             "path": "/books",
 *             "normalizationContext": {"groups": {"api_book_list"}}
 *         },
 *         "post": {
 *             "method": "POST",
 *             "path": "/books",
 *             "security": "frontend.user.isLoggedIn"
 *         }
 *     },
 *     itemOperations={
 *         "get": {
 *             "path": "/books/{id}",
 *             "attributes": {"cache": {"lifetime": 60}}
 *         }
 *     },
 *     attributes={
 *         "pagination_items_per_page": 20,
 *         "persistence": {"storagePid": "3,4", "recursive": 1},
 *         "upload": {"folder": "1:/books/", "allowedFileExtensions": {"jpg", "png"}}
 *     }
 * )
 * @T3api\ApiFilter(SearchFilter::class, properties={"title": "partial", "isbn": "exact"})
 * @T3api\ApiFilter(OrderFilter::class, strategy="ASC", properties={"title", "uid": "DESC"})
 * @T3api\ApiFilter(
 *     DistanceFilter::class,
 *     arguments={"latProperty": "lat", "lngProperty": "lng", "unit": "km"}
 * )
 */
class ApiResourceAnnotationBook extends AbstractEntity
{
    protected string $title = '';

    /**
     * @T3api\ORM\Cascade("persist")
     */
    protected ?Category $category = null;
}
