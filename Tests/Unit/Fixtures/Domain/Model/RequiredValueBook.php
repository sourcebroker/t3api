<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model;

use SourceBroker\T3api\Tests\Unit\Fixtures\Attribute\RequiredValueConfiguration;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

#[RequiredValueConfiguration(optionalValue: 'given')]
class RequiredValueBook extends AbstractEntity {}
