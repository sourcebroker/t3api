<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Service;

use PHPUnit\Framework\Attributes\Test;
use SourceBroker\T3api\Service\ConfigurationValidator;
use SourceBroker\T3api\Tests\Unit\Fixtures\Attribute\RequiredValueConfiguration;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class ConfigurationValidatorTest extends UnitTestCase
{
    #[Test]
    public function validConfigurationIsAccepted(): void
    {
        (new ConfigurationValidator())->validate(
            [new RequiredValueConfiguration(value: 'given'), new RequiredValueConfiguration(value: 'given', optionalValue: 'given')],
            'Vendor\Model\Book'
        );

        $this->addToAssertionCount(1);
    }

    #[Test]
    public function missingRequiredValueThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionCode(1796923629593);
        $this->expectExceptionMessage(
            'Configuration `' . RequiredValueConfiguration::class . '` of `Vendor\Model\Book::$title` is invalid: `value` requires a value.'
        );

        (new ConfigurationValidator())->validate([new RequiredValueConfiguration()], 'Vendor\Model\Book::$title');
    }

    #[Test]
    public function constraintDefinedOutsideOfT3apiIsChecked(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('is invalid: `optionalValue` must not be blank.');

        (new ConfigurationValidator())->validate(
            [new RequiredValueConfiguration(value: 'given', optionalValue: '')],
            'Vendor\Model\Book'
        );
    }
}
