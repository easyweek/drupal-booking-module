<?php

declare(strict_types=1);

namespace Drupal\easyweek_booking\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\ConfigTarget;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Form\RedundantEditableConfigNamesTrait;

/**
 * Settings of EasyWeek Booking: the booking link and the floating button.
 */
class SettingsForm extends ConfigFormBase {

  use RedundantEditableConfigNamesTrait;

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'easyweek_booking_settings';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $button_visible = [
      'visible' => [
        ':input[name="floating_button"]' => ['checked' => TRUE],
      ],
    ];

    $form['url'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Booking link'),
      '#description' => $this->t('Copy your booking link from your EasyWeek account: Integrations and Apps › Booking Widget. <a href=":account" target="_blank" rel="noopener">Open my EasyWeek account</a>', [
        ':account' => 'https://my.easyweek.io/apps/widget',
      ]),
      '#placeholder' => 'https://booking.easyweek.io/your-company',
      '#maxlength' => 2048,
      '#attributes' => ['inputmode' => 'url'],
      '#config_target' => new ConfigTarget('easyweek_booking.settings', 'url', toConfig: static::class . '::trimValue'),
    ];
    $form['floating_button'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Floating button'),
      '#description' => $this->t('Show the booking button in the corner of every page'),
      '#config_target' => 'easyweek_booking.settings:floating_button',
    ];
    $form['button_text'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Button text'),
      '#maxlength' => 255,
      '#states' => $button_visible,
      '#config_target' => 'easyweek_booking.settings:button_text',
    ];
    $form['show_text'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Show the text next to the icon'),
      '#states' => $button_visible,
      '#config_target' => 'easyweek_booking.settings:show_text',
    ];
    $form['position'] = [
      '#type' => 'select',
      '#title' => $this->t('Button position'),
      '#options' => [
        'right' => $this->t('Bottom right'),
        'left' => $this->t('Bottom left'),
      ],
      '#states' => $button_visible,
      '#config_target' => 'easyweek_booking.settings:position',
    ];
    $form['button_background'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Button colour'),
      '#description' => $this->t('A hex colour such as #58B44B. Leave it empty for the EasyWeek green.'),
      '#placeholder' => '#58B44B',
      '#size' => 10,
      '#maxlength' => 7,
      '#states' => $button_visible,
      '#config_target' => new ConfigTarget('easyweek_booking.settings', 'button_background', toConfig: static::class . '::trimValue'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * Removes the spaces around a pasted value before it is validated.
   *
   * @param string $value
   *   The submitted value.
   *
   * @return string
   *   The value without surrounding whitespace.
   */
  public static function trimValue(string $value): string {
    return trim($value);
  }

}
