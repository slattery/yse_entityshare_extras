<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_entityshare_extras\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Request;

/**
 * Tests which nodes a filtered JSON:API request lists.
 */
#[Group('yse_entityshare_extras')]
#[RunTestsInSeparateProcesses]
class NodeFilterAccessTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'filter',
    'text',
    'file',
    'node',
    'serialization',
    'jsonapi',
    'workflows',
    'content_moderation',
    'entity_share',
    'yse_entityshare_extras',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('file');
    $this->installEntitySchema('node');
    $this->installEntitySchema('content_moderation_state');
    $this->installSchema('node', ['node_access']);
    $this->installSchema('file', ['file_usage']);
    $this->installConfig(['system', 'user', 'filter', 'node']);

    // User 1 skips access checks, so it must not be one of the test users.
    $author = $this->createUser(admin: TRUE);
    NodeType::create(['type' => 'page', 'name' => 'Page'])->save();
    foreach (['Published' => 1, 'Unpublished' => 0] as $title => $status) {
      Node::create([
        'type' => 'page',
        'title' => $title,
        'status' => $status,
        'uid' => $author->id(),
      ])->save();
    }
  }

  /**
   * Requests the pages, filtered by title, and returns the listed titles.
   */
  protected function getFilteredTitles(): array {
    $request = Request::create('/jsonapi/node/page', 'GET', [
      'filter' => ['title' => ['operator' => 'CONTAINS', 'value' => 'ublished']],
      'sort' => 'title',
    ]);
    $request->headers->set('Accept', 'application/vnd.api+json');
    $response = $this->container->get('http_kernel')->handle($request);
    $content = (string) $response->getContent();
    $this->assertSame(200, $response->getStatusCode(), $content);
    $document = json_decode($content, TRUE, flags: JSON_THROW_ON_ERROR);
    return array_map(fn (array $item): string => $item['attributes']['title'], $document['data']);
  }

  /**
   * Tests that the permission adds other people's unpublished nodes.
   */
  public function testWithPermission(): void {
    $this->setUpCurrentUser([], ['access content', 'view any unpublished content']);
    $this->assertSame(['Published', 'Unpublished'], $this->getFilteredTitles());
  }

  /**
   * Tests that core leaves the unpublished nodes out without this module.
   */
  public function testWithoutModule(): void {
    $this->disableModules(['yse_entityshare_extras']);
    $this->setUpCurrentUser([], ['access content', 'view any unpublished content']);
    $this->assertSame(['Published'], $this->getFilteredTitles());
  }

  /**
   * Tests that users without the permission only get published nodes.
   */
  public function testWithoutPermission(): void {
    $this->setUpCurrentUser([], ['access content']);
    $this->assertSame(['Published'], $this->getFilteredTitles());
  }

  /**
   * Tests that the permission doesn't replace "access content".
   */
  public function testWithoutAccessContent(): void {
    $this->setUpCurrentUser([], ['view any unpublished content']);
    $this->assertSame([], $this->getFilteredTitles());
  }

  /**
   * Tests that a changed permission is not hidden by a cached response.
   */
  public function testPermissionChange(): void {
    $user = $this->setUpCurrentUser([], ['access content']);
    $this->assertSame(['Published'], $this->getFilteredTitles());

    $role = $this->createRole(['view any unpublished content']);
    $user->addRole($role)->save();
    $this->setCurrentUser($user);
    $this->assertSame(['Published', 'Unpublished'], $this->getFilteredTitles());
  }

  /**
   * Tests that only nodes are affected.
   */
  public function testOtherEntityTypes(): void {
    $account = $this->createUser(['access content', 'view any unpublished content']);
    $access = $this->container->get('module_handler')->invoke(
      'yse_entityshare_extras',
      'jsonapi_entity_filter_access',
      [$this->container->get('entity_type.manager')->getDefinition('user'), $account],
    );
    $this->assertEmpty($access);
  }

}
