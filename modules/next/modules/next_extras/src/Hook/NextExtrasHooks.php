<?php

namespace Drupal\next_extras\Hook;

use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Hook implementations for next_extras.
 */
class NextExtrasHooks {
  use StringTranslationTrait;

  /**
   * Constructs a NextExtrasHooks object.
   */
  public function __construct(
    protected ModuleHandlerInterface $moduleHandler,
  ) {}

  /**
   * Implements hook_entity_base_field_info().
   */
  #[Hook('entity_base_field_info')]
  public function entityBaseFieldInfo(EntityTypeInterface $entity_type) {
    if ($this->moduleHandler->moduleExists('content_translation')) {
      if (in_array($entity_type->id(), [
        'node',
      ])) {
        $fields['content_translations'] = BaseFieldDefinition::create('content_translations')->setLabel($this->t('Content Translations'))->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED)->setComputed(TRUE);
        return $fields;
      }
    }
  }

  /**
   * Implements hook_form_alter().
   */
  #[Hook('form_next_entity_type_config_edit_form_alter')]
  public function formNextEntityTypeConfigEditFormAlter(&$form, FormStateInterface $form_state) {
    /** @var \Drupal\next\Entity\NextEntityTypeConfigInterface $entity */
    $entity = $form_state->getFormObject()->getEntity();
    $form['experimental'] = [
      '#type' => 'details',
      '#title' => $this->t('Experimental'),
      '#group' => 'settings',
    ];
    $form['experimental']['messages'] = [
      '#theme' => 'status_messages',
      '#message_list' => [
        MessengerInterface::TYPE_WARNING => [
          $this->t('DEPRECATED: See On-demand Revalidation.'),
        ],
      ],
    ];
    $form['experimental']['revalidate'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Revalidate'),
      '#description' => $this->t('If checked, a request will be made to the Next.js site for revalidation when the entity is updated.'),
      '#default_value' => $entity->getThirdPartySetting('next_extras', 'revalidate'),
    ];
    $form['experimental']['revalidate_paths'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Paths'),
      '#description' => $this->t('Additional paths to revalidate on entity update. Enter one path per line. Example %example.', [
        '%example' => '/blog',
      ]),
      '#default_value' => $entity->getThirdPartySetting('next_extras', 'revalidate_paths'),
      '#states' => [
        'visible' => [
          ':input[name="revalidate"]' => [
            'checked' => TRUE,
          ],
        ],
      ],
    ];
    $form['#entity_builders'][] = 'next_extras_form_next_entity_type_config_edit_form_builder';
  }

}
