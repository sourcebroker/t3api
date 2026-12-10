<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Service;

use PHPUnit\Framework\Attributes\Test;
use SourceBroker\T3api\Annotation\Serializer\Exclude;
use SourceBroker\T3api\Annotation\Serializer\Groups;
use SourceBroker\T3api\Annotation\Serializer\MaxDepth;
use SourceBroker\T3api\Annotation\Serializer\SerializedName;
use SourceBroker\T3api\Annotation\Serializer\Type\CurrentFeUser;
use SourceBroker\T3api\Annotation\Serializer\Type\Image;
use SourceBroker\T3api\Annotation\Serializer\Type\RecordUri;
use SourceBroker\T3api\Annotation\Serializer\VirtualProperty;
use SourceBroker\T3api\Service\SerializerMetadataService;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\Person;
use SourceBroker\T3api\Tests\Unit\Fixtures\Service\LegacySerializerMetadataService;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Usage of t3api 5.0 which has to keep working until 6.0.
 */
class SerializerMetadataServiceBackwardCompatibilityTest extends UnitTestCase
{
    #[Test]
    public function annotationObjectsCanBeCreatedWithoutConstructorArguments(): void
    {
        $groups = new Groups();
        $groups->groups = ['api_example'];
        $image = new Image();
        $image->width = '800c';
        $recordUri = new RecordUri();
        $recordUri->identifier = 'tx_example';
        $maxDepth = new MaxDepth();
        $maxDepth->depth = 2;
        $serializedName = new SerializedName();
        $serializedName->name = 'exampleName';
        $exclude = new Exclude();
        $exclude->if = 'true';
        $virtualProperty = new VirtualProperty();
        $virtualProperty->name = 'example';

        self::assertSame(
            [
                'groups' => ['api_example'],
                'type' => 'RecordUri<\'tx_example\'>',
                'max_depth' => 2,
                'serialized_name' => 'exampleName',
                'exclude_if' => 'true',
            ],
            self::callProtectedMethod(
                SerializerMetadataService::class,
                'getPropertyMetadataFromAnnotations',
                [[$groups, $image, $recordUri, $maxDepth, $serializedName, $exclude, $virtualProperty]]
            )
        );
        self::assertSame(['800c', null, null, null, null], $image->getParams());
    }

    #[Test]
    public function currentFeUserCanBeCreatedWithArrayOfValues(): void
    {
        $deprecations = [];
        set_error_handler(static function (int $errno, string $message) use (&$deprecations): bool {
            // Deprecation of old class name is triggered only on first autoload in the process
            if (str_starts_with($message, 'Passing an array')) {
                $deprecations[] = $message;
            }

            return true;
        }, E_USER_DEPRECATED);

        try {
            $currentFeUser = new CurrentFeUser(['value' => Person::class]);
            new CurrentFeUser(Person::class);
        } finally {
            restore_error_handler();
        }

        self::assertSame([Person::class], $currentFeUser->getParams());
        self::assertCount(1, $deprecations);
    }

    #[Test]
    public function protectedMethodsCanBeOverriddenWithSignaturesOfPreviousVersion(): void
    {
        $reflectionClass = new \ReflectionClass(Person::class);

        self::assertSame(
            self::callProtectedMethod(SerializerMetadataService::class, 'getForClass', [$reflectionClass]),
            self::callProtectedMethod(LegacySerializerMetadataService::class, 'getForClass', [$reflectionClass])
        );
    }

    private static function callProtectedMethod(string $className, string $methodName, array $arguments): mixed
    {
        return (new \ReflectionMethod($className, $methodName))->invokeArgs(null, $arguments);
    }
}
