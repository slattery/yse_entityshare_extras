<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_entityshare_extras\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests installing and uninstalling the module.
 */
#[Group('yse_entityshare_extras')]
#[RunTestsInSeparateProcesses]
class InstallTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user'];

  /**
   * Tests that the module installs with its dependencies and uninstalls.
   */
  public function testInstallUninstall(): void {
    $this->installEntitySchema('user');
    $this->installSchema('user', ['users_data']);

    $this->container->get('module_installer')->install(['yse_entityshare_extras']);
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('yse_entityshare_extras'));
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('entity_share'));
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('jsonapi'));

    \Drupal::service('module_installer')->uninstall(['yse_entityshare_extras']);
    $this->assertFalse(\Drupal::moduleHandler()->moduleExists('yse_entityshare_extras'));
  }

}
