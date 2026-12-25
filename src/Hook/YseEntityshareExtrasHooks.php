<?php

declare(strict_types=1);

namespace Drupal\yse_entityshare_extras\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * Hook implementations for yse_entityshare_extras.
 */
class YseEntityshareExtrasHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name !== 'help.page.yse_entityshare_extras') {
      return NULL;
    }
    $topic = Url::fromRoute('help.help_topic', ['id' => 'yse_entityshare_extras.sharing_unpublished']);
    return '<h2>' . $this->t('About') . '</h2>'
      . '<p>' . $this->t('The YSE Entity Share Extras module lets filtered JSON:API requests, such as those Entity Share makes, list unpublished content for users who may view it. See <a href=":topic">Sharing unpublished content</a> for how to set it up.', [':topic' => $topic->toString()]) . '</p>';
  }

}
