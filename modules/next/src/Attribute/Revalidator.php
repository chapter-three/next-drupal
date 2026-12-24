<?php

declare(strict_types=1);

namespace Drupal\next\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;

/**
 * Defines a revalidator attribute object.
 *
 * @see \Drupal\next\Annotation\Revalidator
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class Revalidator extends Plugin {

  /**
   * Constructs a Revalidator attribute.
   *
   * @param string $id
   *   The plugin ID.
   * @param string $label
   *   The label of the plugin.
   * @param string $description
   *   The description of the plugin.
   * @param class-string|null $deriver
   *   (optional) The deriver class.
   */
  public function __construct(
    public readonly string $id,
    public readonly string $label = '',
    public readonly string $description = '',
    public readonly ?string $deriver = NULL,
  ) {}

}
