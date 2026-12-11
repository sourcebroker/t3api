<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Utility;

use PHPUnit\Framework\Attributes\Test;
use SourceBroker\T3api\Utility\ConfigurationFileUtility;
use TYPO3\CMS\Core\Package\PackageInterface;
use TYPO3\CMS\Core\Package\PackageManager;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class ConfigurationFileUtilityTest extends UnitTestCase
{
    private string $extensionPath;

    private ?PackageManager $originalPackageManager = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extensionPath = sys_get_temp_dir() . '/' . uniqid('t3api_test_', true) . '/';
        GeneralUtility::mkdir_deep($this->extensionPath . 'Configuration/T3api/Resources/');

        $packageManagerProperty = new \ReflectionProperty(ExtensionManagementUtility::class, 'packageManager');
        if ($packageManagerProperty->isInitialized()) {
            $this->originalPackageManager = $packageManagerProperty->getValue();
        }

        $package = self::createStub(PackageInterface::class);
        $package->method('getPackagePath')->willReturn($this->extensionPath);
        $packageManager = self::createStub(PackageManager::class);
        $packageManager->method('getActivePackages')->willReturn(['t3api_test' => $package]);
        $packageManager->method('isPackageActive')->willReturn(true);
        $packageManager->method('getPackage')->willReturn($package);
        ExtensionManagementUtility::setPackageManager($packageManager);
    }

    protected function tearDown(): void
    {
        GeneralUtility::rmdir($this->extensionPath, true);
        if ($this->originalPackageManager !== null) {
            ExtensionManagementUtility::setPackageManager($this->originalPackageManager);
        }

        parent::tearDown();
    }

    #[Test]
    public function filesAreSearchedOnlyOnce(): void
    {
        $directory = 'Configuration/T3api/Resources/';
        touch($this->extensionPath . $directory . 'b.yml');
        touch($this->extensionPath . $directory . 'a.yaml');

        $files = ConfigurationFileUtility::getYamlFilesOfLoadedExtensions($directory);
        touch($this->extensionPath . $directory . 'c.yaml');

        self::assertSame(
            [$this->extensionPath . $directory . 'a.yaml', $this->extensionPath . $directory . 'b.yml'],
            $files
        );
        self::assertSame($files, ConfigurationFileUtility::getYamlFilesOfLoadedExtensions($directory));
    }

    #[Test]
    public function missingDirectoryReturnsNoFiles(): void
    {
        self::assertSame([], ConfigurationFileUtility::getYamlFilesOfLoadedExtensions('Configuration/T3api/Missing/'));
    }
}
