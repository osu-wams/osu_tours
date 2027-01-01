<?php

declare(strict_types=1);

namespace Drupal\osu_tours\Hook;

use Drupal\Core\Block\BlockManagerInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;

/**
 * OSU Tours Hooks.
 */
class OsuToursHooks {

  public function __construct(
    private readonly RouteMatchInterface $routeMatch,
    private readonly BlockManagerInterface $blockManager,
  ) {}

  /**
   * Implements hook_preprocess_attachments().
   */
  #[Hook('preprocess_attachments')]
  public function pageAttachments(array &$variables): void {
    $variables['#attached']['library'][] = 'osu_tours/osu_tours';
  }

  /**
   * Implements hook_preprocess_page().
   */
  #[Hook('preprocess_page')]
  public function pagePreProcess(array &$variables): void {
    $route_name = $this->routeMatch->getRouteName();

    // Only inject on the user profile page.
    if ($route_name === 'entity.user.canonical') {
      $plugin_block = $this->blockManager->createInstance('role_based_tours_block', []);
      $block = $plugin_block->build();

      // Inject the block into the page content region.
      $variables['page']['content']['osu_tours_block'] = $block;
    }
  }

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme(array $existing, string $type, string $theme, string $path): array {
    return [
      'role_based_tours_block' => [
        'variables' => ['links' => []],
        'template' => 'role-based-tours-block',
      ],
    ];
  }

}
