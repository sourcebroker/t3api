<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Service;

use Doctrine\Common\Annotations\AnnotationReader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SourceBroker\T3api\Annotation\Serializer\Groups;
use SourceBroker\T3api\Annotation\Serializer\Type\Image;
use SourceBroker\T3api\Annotation\Serializer\Type\RecordUri;
use SourceBroker\T3api\Service\SerializerMetadataService;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Address;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Category;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Company;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\EmptyGroupsAnnotationBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Group;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\MissingGroupsAttributeBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\MissingMaxDepthAnnotationBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\MissingRecordUriVirtualPropertyBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Person;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\SerializerAnnotationBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\SerializerAttributeBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Tag;
use Symfony\Component\PropertyInfo\Type;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class SerializerMetadataServiceTest extends UnitTestCase
{
    public static function getPropertyMetadataFromAnnotationsReturnsCorrectValueDataProvider(): array
    {
        return [
            'Groups' => [
                static function () {
                    $groups = new Groups();
                    $groups->groups = ['api_example_group_1234', 'api_another_example_group'];

                    return [$groups];
                },
                [
                    'groups' => [
                        'api_example_group_1234',
                        'api_another_example_group',
                    ],
                ],
            ],
            'Type - Image (with width and height)' => [
                static function () {
                    $image = new Image();
                    $image->width = '800c';
                    $image->height = '600';

                    return [$image];
                },
                [
                    'type' => 'Image<\'800c\',\'600\',\'\',\'\',\'\'>',
                ],
            ],
            'Type - Image (with maxWidth)' => [
                static function () {
                    $image = new Image();
                    $image->maxWidth = 450;

                    return [$image];
                },
                [
                    'type' => 'Image<\'\',\'\',\'450\',\'\',\'\'>',
                ],
            ],
            'Type - RecordUri' => [
                static function () {
                    $recordUri = new RecordUri();
                    $recordUri->identifier = 'tx_example_identifier';

                    return [$recordUri];
                },
                [
                    'type' => 'RecordUri<\'tx_example_identifier\'>',
                ],
            ],
            'RecordUri with groups' => [
                static function () {
                    $recordUri = new RecordUri();
                    $recordUri->identifier = 'tx_another_identifier';
                    $groups = new Groups();
                    $groups->groups = ['api_group_sample', 'api_group_sample_2'];

                    return [$groups, $recordUri];
                },
                [
                    'type' => 'RecordUri<\'tx_another_identifier\'>',
                    'groups' => [
                        'api_group_sample',
                        'api_group_sample_2',
                    ],
                ],
            ],
        ];
    }

    /**
     * @dataProvider getPropertyMetadataFromAnnotationsReturnsCorrectValueDataProvider
     * @test
     *
     * @throws \ReflectionException
     */
    #[DataProvider('getPropertyMetadataFromAnnotationsReturnsCorrectValueDataProvider')]
    #[Test]
    public static function getPropertyMetadataFromAnnotationsReturnsCorrectValue(
        callable $annotations,
        array $expectedResult
    ): void {
        self::assertEqualsCanonicalizing(
            $expectedResult,
            self::callProtectedMethod('getPropertyMetadataFromAnnotations', [$annotations()])
        );
    }

    public static function stringifyPropertyTypeReturnsCorrectValueDataProvider(): array
    {
        $dateTimeFormat = PHP_VERSION_ID >= 70300 ? \DateTimeInterface::RFC3339_EXTENDED : 'Y-m-d\TH:i:s.uP';

        return [
            'DateTime' => [
                new Type('object', false, 'DateTime'),
                sprintf('DateTime<\'%s\'>', $dateTimeFormat),
            ],
            'DateTimeImmutable' => [
                new Type('object', true, 'DateTimeImmutable'),
                sprintf('DateTimeImmutable<\'%s\'>', $dateTimeFormat),
            ],
            'TYPO3\CMS\Extbase\Persistence\ObjectStorage<TYPO3\CMS\Extbase\Domain\Model\FileReference>' => [
                new Type(
                    'object',
                    false,
                    'TYPO3\CMS\Extbase\Persistence\ObjectStorage',
                    true,
                    null,
                    new Type('object', false, 'TYPO3\CMS\Extbase\Domain\Model\FileReference')
                ),
                'TYPO3\CMS\Extbase\Persistence\ObjectStorage<TYPO3\CMS\Extbase\Domain\Model\FileReference>',
            ],
            'TYPO3\CMS\Extbase\Domain\Model\FileReference' => [
                new Type('object', true, 'TYPO3\CMS\Extbase\Domain\Model\FileReference'),
                'TYPO3\CMS\Extbase\Domain\Model\FileReference',
            ],
            'string' => [
                new Type('string'),
                'string',
            ],
            'bool' => [
                new Type('bool'),
                'bool',
            ],
            'int' => [
                new Type('int'),
                'int',
            ],
            'float' => [
                new Type('float'),
                'float',
            ],
            'array<string>' => [
                new Type('array', false, null, true, null, new Type('string')),
                'array<string>',
            ],
            'array<\TYPO3\CMS\Extbase\Domain\Model\FileReference>' => [
                new Type(
                    'array',
                    false,
                    null,
                    true,
                    null,
                    new Type('object', false, 'TYPO3\CMS\Extbase\Domain\Model\FileReference')
                ),
                'array<TYPO3\CMS\Extbase\Domain\Model\FileReference>',
            ],
            'array' => [
                new Type('array'),
                'array',
            ],
        ];
    }

    /**
     * @dataProvider stringifyPropertyTypeReturnsCorrectValueDataProvider
     * @test
     *
     * @throws \ReflectionException
     */
    #[DataProvider('stringifyPropertyTypeReturnsCorrectValueDataProvider')]
    #[Test]
    public static function stringifyPropertyTypeReturnsCorrectValue(Type $type, string $expectedType): void
    {
        self::assertEquals(
            $expectedType,
            self::callProtectedMethod('stringifyPropertyType', [$type])
        );
    }

    public static function getPropertiesReturnsCorrectValueDataProvider(): array
    {
        $dateTimeFormat = PHP_VERSION_ID >= 70300 ? \DateTimeInterface::RFC3339_EXTENDED : 'Y-m-d\TH:i:s.uP';

        return [
            Person::class => [
                Person::class,
                [
                    'id' => [
                        'type' => 'int',
                        'read_only' => true,
                    ],
                    'groups' => [
                        'type' => 'TYPO3\CMS\Extbase\Persistence\ObjectStorage<SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Group>',
                    ],
                    'categories' => [
                        'type' => 'TYPO3\CMS\Extbase\Persistence\ObjectStorage<SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Category>',
                    ],
                    'address' => [
                        'type' => \SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Address::class,
                    ],
                    'firstName' => [
                        'type' => 'string',
                    ],
                    'lastName' => [
                        'type' => 'string',
                    ],
                    'maidenName' => [
                        'type' => 'string',
                        'serialized_name' => 'familyName',
                    ],
                    'dateOfBirth' => [
                        'type' => sprintf('DateTime<\'%s\'>', $dateTimeFormat),
                    ],
                    'created' => [
                        'type' => sprintf('DateTimeImmutable<\'%s\'>', $dateTimeFormat),
                    ],
                    'bankAccountNumber' => [
                        'type' => 'string',
                        'groups' => [
                            'accountancy',
                        ],
                    ],
                    'hidden' => [
                        'type' => 'bool',
                    ],
                ],
            ],
            Company::class => [
                Company::class,
                [
                    'id' => [
                        'type' => 'int',
                        'read_only' => true,
                    ],
                    'name' => [
                        'type' => 'string',
                    ],
                    'groups' => [
                        'type' => 'TYPO3\CMS\Extbase\Persistence\ObjectStorage<SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Group>',
                    ],
                    'categories' => [
                        'type' => 'TYPO3\CMS\Extbase\Persistence\ObjectStorage<SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Category>',
                    ],
                    'address' => [
                        'type' => \SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Address::class,
                    ],
                    'bankAccountNumber' => [
                        'type' => 'string',
                        'groups' => [
                            'accountancy',
                        ],
                    ],
                    'invoiceAddress' => [
                        'type' => \SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Address::class,
                    ],
                    'hidden' => [
                        'type' => 'bool',
                    ],
                ],
            ],
            Group::class => [
                Group::class,
                [
                    'title' => [
                        'type' => 'string',
                    ],
                ],
            ],
            Tag::class => [
                Tag::class,
                [
                    'title' => [
                        'type' => 'string',
                    ],
                ],
            ],
            Category::class => [
                Category::class,
                [
                    'title' => [
                        'type' => 'string',
                    ],
                ],
            ],
            Address::class => [
                Address::class,
                [
                    'street' => [
                        'type' => 'string',
                    ],
                    'zip' => [
                        'type' => 'string',
                    ],
                    'city' => [
                        'type' => 'string',
                    ],
                    'created' => [
                        'type' => sprintf('DateTimeImmutable<\'%s\'>', $dateTimeFormat),
                    ],
                    'modified' => [
                        'type' => sprintf('DateTime<\'%s\'>', $dateTimeFormat),
                    ],
                ],
            ],
        ];
    }

    /**
     * @throws \ReflectionException
     * @dataProvider getPropertiesReturnsCorrectValueDataProvider
     * @test
     */
    #[DataProvider('getPropertiesReturnsCorrectValueDataProvider')]
    #[Test]
    public static function getPropertiesReturnsCorrectValue(string $className, mixed $expectedType): void
    {
        self::assertEquals(
            $expectedType,
            self::callProtectedMethod(
                'getProperties',
                [
                    new \ReflectionClass($className),
                    new AnnotationReader(),
                ]
            )
        );
    }

    public static function getVirtualPropertiesReturnsCorrectValueDataProvider(): array
    {
        return [
            Person::class => [
                Person::class,
                [
                    'getFullName' => [
                        'type' => 'string',
                        'serialized_name' => 'fullName',
                        'name' => 'fullName',
                    ],
                    'getTagIds' => [
                        'type' => 'array<int>',
                        'serialized_name' => 'tagIds',
                        'name' => 'tagIds',
                    ],
                    'getIdsOfAssignedGroups' => [
                        'type' => 'array<int>',
                        'name' => 'groupIds',
                        'serialized_name' => 'groupIds',
                    ],
                    'getTags' => [
                        'name' => 'tags',
                        'serialized_name' => 'tags',
                        'type' => 'TYPO3\CMS\Extbase\Persistence\ObjectStorage<SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Tag>',
                    ],
                    'getBankAccountIban' => [
                        'name' => 'bankAccountIban',
                        'serialized_name' => 'bankAccountIban',
                        'type' => 'string',
                    ],
                    'getPrivateAddress' => [
                        'name' => 'privateAddress',
                        'serialized_name' => 'privateAddress',
                        'type' => 'ExampleTypeWithNestedParams<\'PrivateAddress\',\'{"parameter1":"value1","parameter2":["value2a","value2b"],"parameter3":{"parameter3a":"value3a","parameter3b":3}}\'>',
                    ],
                ],
            ],
            Company::class => [
                Company::class,
                [
                    'getTagIds' => [
                        'type' => 'array<int>',
                        'serialized_name' => 'tagIds',
                        'name' => 'tagIds',
                    ],
                    'getIdsOfAssignedGroups' => [
                        'type' => 'array<int>',
                        'name' => 'groupIds',
                        'serialized_name' => 'groupIds',
                    ],
                    'getTags' => [
                        'name' => 'tags',
                        'serialized_name' => 'tags',
                        'type' => 'TYPO3\CMS\Extbase\Persistence\ObjectStorage<SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Tag>',
                    ],
                    'getBankAccountIban' => [
                        'name' => 'bankAccountIban',
                        'serialized_name' => 'bankAccountIban',
                        'type' => 'string',
                    ],
                ],
            ],
            Group::class => [
                Group::class,
                [
                    'getNumberOfAssignedEntries' => [
                        'name' => 'numberOfAssignedEntries',
                        'serialized_name' => 'numberOfAssignedEntries',
                        'type' => 'int',
                    ],
                ],
            ],
            Tag::class => [
                Tag::class,
                [],
            ],
            Category::class => [
                Category::class,
                [],
            ],
            Address::class => [
                Address::class,
                [],
            ],
        ];
    }

    /**
     * @throws \ReflectionException
     * @dataProvider getVirtualPropertiesReturnsCorrectValueDataProvider
     * @test
     */
    #[DataProvider('getVirtualPropertiesReturnsCorrectValueDataProvider')]
    #[Test]
    public static function getVirtualPropertiesReturnsCorrectValue(string $className, mixed $expectedType): void
    {
        self::assertEquals(
            $expectedType,
            self::callProtectedMethod(
                'getVirtualProperties',
                [
                    new \ReflectionClass($className),
                    new AnnotationReader(),
                ]
            )
        );
    }

    #[Test]
    public function metadataFromAttributesIsTheSameAsFromAnnotations(): void
    {
        $annotationMetadata = self::callProtectedMethod('getForClass', [new \ReflectionClass(SerializerAnnotationBook::class)]);
        $attributeMetadata = self::callProtectedMethod('getForClass', [new \ReflectionClass(SerializerAttributeBook::class)]);

        self::assertSame($annotationMetadata, $attributeMetadata);
        self::assertSame(
            [
                'groups' => ['api_book', 'api_book_list'],
                'serialized_name' => 'bookTitle',
                'max_depth' => 2,
                'type' => 'string',
            ],
            $attributeMetadata['properties']['title']
        );
        self::assertSame('detailUri', $attributeMetadata['virtual_properties']['getDetailUri']['name']);
        self::assertSame('available', $attributeMetadata['virtual_properties']['isAvailable']['name']);
    }

    public static function missingRequiredValueThrowsExceptionDataProvider(): array
    {
        return [
            'attribute of property' => [
                MissingGroupsAttributeBook::class,
                '`' . MissingGroupsAttributeBook::class . '::$title` is invalid: `groups` requires a value',
            ],
            'annotation of property' => [
                MissingMaxDepthAnnotationBook::class,
                '`' . MissingMaxDepthAnnotationBook::class . '::$category` is invalid: `depth` requires a value',
            ],
            'attribute of virtual property' => [
                MissingRecordUriVirtualPropertyBook::class,
                '`' . MissingRecordUriVirtualPropertyBook::class . '::getDetailUri()` is invalid: `identifier` requires a value',
            ],
        ];
    }

    #[DataProvider('missingRequiredValueThrowsExceptionDataProvider')]
    #[Test]
    public function missingRequiredValueThrowsException(string $className, string $expectedMessage): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($expectedMessage);

        self::callProtectedMethod('getForClass', [new \ReflectionClass($className)]);
    }

    #[Test]
    public function emptyGroupsAreAllowed(): void
    {
        self::assertSame(
            [],
            self::callProtectedMethod('getForClass', [new \ReflectionClass(EmptyGroupsAnnotationBook::class)])['properties']['title']['groups']
        );
    }

    /**
     * @throws \ReflectionException
     */
    protected static function callProtectedMethod(
        string $methodName,
        array $arguments = [],
        object|null $object = null
    ): mixed {
        $serializerMetadataServiceReflection = new \ReflectionClass(SerializerMetadataService::class);
        $method = $serializerMetadataServiceReflection->getMethod($methodName);

        return $method->invokeArgs($object ? $object : null, $arguments);
    }
}
