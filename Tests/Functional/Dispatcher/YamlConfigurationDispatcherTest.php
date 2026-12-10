<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Functional\Dispatcher;

use PHPUnit\Framework\Attributes\Test;

/**
 * `Article` is configured only in YAML files of the fixture extension, see `Configuration/T3api/`.
 */
class YamlConfigurationDispatcherTest extends AbstractDispatcherTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $connection = $this->getConnectionPool()->getConnectionForTable('tx_functionaltest_domain_model_article');
        foreach ([1 => 'Banana', 2 => 'Apple', 3 => 'Cherry'] as $uid => $title) {
            $connection->insert('tx_functionaltest_domain_model_article', ['uid' => $uid, 'pid' => 0, 'title' => $title, 'crdate' => 1577836800, 'tstamp' => 1577836800]);
        }
    }

    #[Test]
    public function filterConfiguredInYamlOrdersCollection(): void
    {
        self::assertSame(['Apple', 'Banana', 'Cherry'], $this->getTitles(['order' => ['title' => 'asc']]));
        self::assertSame(['Cherry', 'Banana', 'Apple'], $this->getTitles(['order' => ['title' => 'desc']]));
    }

    private function getTitles(array $queryParams): array
    {
        $response = json_decode(
            $this->dispatchGet('https://example.com/_api/articles?' . http_build_query($queryParams)),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return array_column($response['hydra:member'], 'title');
    }
}
