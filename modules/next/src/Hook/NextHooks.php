<?php

namespace Drupal\next\Hook;

use Drupal\content_moderation\EntityOperations;
use Drupal\Core\DependencyInjection\ClassResolverInterface;
use Drupal\Core\Entity\EntityDisplayRepositoryInterface;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\next\Event\EntityActionEvent;
use Drupal\next\Event\EntityActionEventInterface;
use Drupal\next\EventSubscriber\EntityActionEventDispatcher;

/**
 * Hook implementations for next.
 */
class NextHooks {

  /**
   * Constructs a NextHooks object.
   */
  public function __construct(
    protected ModuleHandlerInterface $moduleHandler,
    protected EntityDisplayRepositoryInterface $entityDisplayRepository,
    protected ClassResolverInterface $classResolver,
    protected EntityActionEventDispatcher $entityActionEventDispatcher,
  ) {}

  /**
   * Implements hook_decoupled_router_info_alter().
   */
  #[Hook('decoupled_router_info_alter')]
  public function decoupledRouterInfoAlter(array &$output, array $context) {
    if (!isset($output['entity']['canonical'])) {
      return;
    }
    // If this entity has a canonical url, add the relative url to the output.
    // This saves an extra trip to JSON:API to fetch the path alias.
    /** @var \Drupal\Core\Entity\EntityInterface $entity */
    $entity = $context['entity'];
    $path = $entity->toUrl()->toString(TRUE);
    if ($path) {
      $output['entity']['path'] = $path->getGeneratedUrl();
    }
  }

  /**
   * Implements hook_next_site_preview_alter().
   */
  #[Hook('next_site_preview_alter')]
  public function nextSitePreviewAlter(array &$preview, array $context) {
    if (!$this->moduleHandler->moduleExists('content_moderation')) {
      return;
    }
    /** @var \Drupal\next\Plugin\SitePreviewerInterface $plugin */
    $plugin = $context['plugin'];
    if ($plugin->getId() !== 'iframe') {
      return;
    }
    /** @var \Drupal\Core\Entity\EntityInterface $entity */
    $entity = $context['entity'];
    $display = $this->entityDisplayRepository->getViewDisplay($entity->getEntityTypeId(), $entity->bundle());
    // Add the content moderation control form to the preview.
    $build = [];
    $this->classResolver->getInstanceFromDefinition(EntityOperations::class)->entityView($build, $entity, $display, $display->getMode());
    if (isset($build['content_moderation_control'])) {
      // Pull the moderation form to the top.
      $build['content_moderation_control']['#weight'] = -100;
      $preview['content_moderation_control'] = $build['content_moderation_control'];
    }
  }

  /**
   * Implements hook_entity_insert().
   */
  #[Hook('entity_insert')]
  public function entityInsert(EntityInterface $entity) {
    $event = EntityActionEvent::createFromEntity($entity, EntityActionEventInterface::INSERT_ACTION);
    $this->entityActionEventDispatcher->addEvent($event);
  }

  /**
   * Implements hook_entity_update().
   */
  #[Hook('entity_update')]
  public function entityUpdate(EntityInterface $entity) {
    $event = EntityActionEvent::createFromEntity($entity, EntityActionEventInterface::UPDATE_ACTION);
    $this->entityActionEventDispatcher->addEvent($event);
  }

  /**
   * Implements hook_entity_predelete().
   */
  #[Hook('entity_predelete')]
  public function entityPredelete(EntityInterface $entity) {
    $event = EntityActionEvent::createFromEntity($entity, EntityActionEventInterface::DELETE_ACTION);
    $this->entityActionEventDispatcher->addEvent($event);
  }

  /**
   * Implements hook_entity_translation_delete().
   */
  #[Hook('entity_translation_delete')]
  public function entityTranslationDelete(EntityInterface $translation) {
    $event = EntityActionEvent::createFromEntity($translation, EntityActionEventInterface::DELETE_ACTION);
    $this->entityActionEventDispatcher->addEvent($event);
  }

}
