<?php

defined('ABSPATH') || exit;

declare(strict_types=1);

namespace WPZylos\Framework\Requirements\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WPZylos\Framework\Requirements\RequirementsConfig;
use WPZylos\Framework\Requirements\RequirementsErrorHandler;
use WPZylos\Framework\Requirements\RequirementsServiceProvider;
use WPZylos\Framework\Requirements\Contracts\RequirementInterface;
use WPZylos\Framework\Requirements\Contracts\RequirementsCheckerInterface;
use WPZylos\Framework\Requirements\Requirements\MultisiteRequirement;
use WPZylos\Framework\Requirements\Requirements\PhpExtensionRequirement;
use WPZylos\Framework\Requirements\Requirements\PhpVersionRequirement;
use WPZylos\Framework\Requirements\Requirements\PluginRequirement;
use WPZylos\Framework\Requirements\Requirements\WordPressVersionRequirement;

/**
 * Tests for requirements infrastructure classes.
 */
class RequirementsInfrastructureTest extends TestCase
{
    public function testRequirementsConfigClassExists(): void
    {
        $this->assertTrue(class_exists(RequirementsConfig::class));
    }

    public function testRequirementsErrorHandlerClassExists(): void
    {
        $this->assertTrue(class_exists(RequirementsErrorHandler::class));
    }

    public function testRequirementsServiceProviderIsInstantiable(): void
    {
        $provider = new RequirementsServiceProvider();
        $this->assertInstanceOf(RequirementsServiceProvider::class, $provider);
    }

    public function testRequirementInterfaceExists(): void
    {
        $this->assertTrue(interface_exists(RequirementInterface::class));
    }

    public function testRequirementsCheckerInterfaceExists(): void
    {
        $this->assertTrue(interface_exists(RequirementsCheckerInterface::class));
    }

    // --- Individual Requirements ---

    public function testPhpVersionRequirementExists(): void
    {
        $this->assertTrue(class_exists(PhpVersionRequirement::class));
    }

    public function testPhpVersionRequirementImplementsInterface(): void
    {
        $implements = class_implements(PhpVersionRequirement::class);
        $this->assertContains(RequirementInterface::class, $implements);
    }

    public function testWpVersionRequirementExists(): void
    {
        $this->assertTrue(class_exists(WordPressVersionRequirement::class));
    }

    public function testMultisiteRequirementExists(): void
    {
        $this->assertTrue(class_exists(MultisiteRequirement::class));
    }

    public function testPhpExtensionRequirementExists(): void
    {
        $this->assertTrue(class_exists(PhpExtensionRequirement::class));
    }

    public function testPluginRequirementExists(): void
    {
        $this->assertTrue(class_exists(PluginRequirement::class));
    }

    public function testPhpVersionRequirementPasses(): void
    {
        $requirement = new PhpVersionRequirement('7.0.0');
        $this->assertTrue($requirement->isSatisfied());
    }

    public function testPhpVersionRequirementFailsWithHighVersion(): void
    {
        $requirement = new PhpVersionRequirement('99.0.0');
        $this->assertFalse($requirement->isSatisfied());
    }

    public function testPhpExtensionRequirementPasses(): void
    {
        $requirement = new PhpExtensionRequirement('json');
        $this->assertTrue($requirement->isSatisfied());
    }

    public function testPhpExtensionRequirementFailsForMissing(): void
    {
        $requirement = new PhpExtensionRequirement('nonexistent_extension_xyz');
        $this->assertFalse($requirement->isSatisfied());
    }
}
