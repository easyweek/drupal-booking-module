<?php

declare(strict_types=1);

namespace Drupal\easyweek_booking\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\easyweek_booking\BookingLink;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Shows the EasyWeek booking form inside a page.
 */
#[Block(
  id: 'easyweek_booking_form',
  admin_label: new TranslatableMarkup('EasyWeek booking form'),
  category: new TranslatableMarkup('EasyWeek'),
)]
class BookingFormBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The settings each display type uses, besides the booking link.
   */
  protected const FIELDS = [
    'embed' => ['width', 'height', 'title'],
    'page' => ['title'],
    'button' => ['text'],
  ];

  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    protected ConfigFactoryInterface $configFactory,
    protected AccountInterface $currentUser,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('config.factory'),
      $container->get('current_user'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration(): array {
    return [
      'type' => 'embed',
      'url' => '',
      'width' => 550,
      'height' => 600,
      'text' => (string) $this->t('Book now'),
      'title' => (string) $this->t('Online booking'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state): array {
    $form['type'] = [
      '#type' => 'select',
      '#title' => $this->t('Show as'),
      '#options' => [
        'embed' => $this->t('Booking form inside the page'),
        'page' => $this->t('Booking form over the full height of the screen'),
        'button' => $this->t('Link that opens the booking form'),
      ],
      '#default_value' => $this->configuration['type'],
    ];
    $form['url'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Booking link'),
      '#description' => $this->t('Leave it empty to use the booking link from the EasyWeek Booking settings. A deeper link opens a location or a service straight away, for example https://booking.easyweek.io/your-company/123/456.'),
      '#default_value' => $this->configuration['url'],
      '#placeholder' => 'https://booking.easyweek.io/your-company',
      '#maxlength' => 2048,
      '#attributes' => ['inputmode' => 'url'],
    ];
    $form['width'] = [
      '#type' => 'number',
      '#title' => $this->t('Width'),
      '#field_suffix' => $this->t('pixels'),
      '#default_value' => $this->configuration['width'],
      '#min' => 1,
      '#step' => 1,
      '#states' => $this->statesOf('width'),
    ];
    $form['height'] = [
      '#type' => 'number',
      '#title' => $this->t('Height'),
      '#field_suffix' => $this->t('pixels'),
      '#default_value' => $this->configuration['height'],
      '#min' => 1,
      '#step' => 1,
      '#states' => $this->statesOf('height'),
    ];
    $form['text'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Link text'),
      '#default_value' => $this->configuration['text'],
      '#maxlength' => 255,
      '#states' => $this->statesOf('text'),
    ];
    $form['title'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Form title'),
      '#description' => $this->t('Screen readers announce it. It is not shown on the page.'),
      '#default_value' => $this->configuration['title'],
      '#maxlength' => 255,
      '#states' => $this->statesOf('title'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockValidate($form, FormStateInterface $form_state): void {
    $url = trim($form_state->getValue('url'));
    if ($url !== '' && !BookingLink::isValid($url)) {
      $form_state->setErrorByName('url', $this->t('The booking link must start with https://, for example https://booking.easyweek.io/your-company.'));
    }

    $type = $form_state->getValue('type');
    // An unknown type already has the error of the select element.
    if (!isset(self::FIELDS[$type])) {
      return;
    }

    // Only the fields of the chosen display are required; the others are
    // hidden and are not saved.
    foreach (self::FIELDS[$type] as $name) {
      if (trim((string) $form_state->getValue($name)) === '') {
        $form_state->setErrorByName($name, $this->t('@name field is required.', ['@name' => $form[$name]['#title']]));
      }
    }
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state): void {
    $type = $form_state->getValue('type');
    $this->configuration['type'] = $type;
    $this->configuration['url'] = trim($form_state->getValue('url'));
    foreach (self::FIELDS[$type] as $name) {
      $value = $form_state->getValue($name);
      $this->configuration[$name] = in_array($name, ['width', 'height'], TRUE) ? (int) $value : $value;
    }
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $settings = $this->configFactory->get('easyweek_booking.settings');
    $site_url = $settings->get('url');
    $site_url_valid = is_string($site_url) && BookingLink::isValid($site_url);
    // An empty link in the block means the link from the settings.
    $url = $this->configuration['url'] !== '' ? $this->configuration['url'] : $site_url;

    $build = ['#cache' => ['tags' => $settings->getCacheTags()]];

    if (!is_string($url) || !BookingLink::isValid($url)) {
      // Visitors see nothing; whoever can fix the link sees what to do.
      $build['#cache']['contexts'] = ['user.permissions'];
      if ($this->currentUser->hasPermission('administer easyweek booking')) {
        $build['notice'] = [
          '#type' => 'html_tag',
          '#tag' => 'p',
          '#attributes' => ['class' => ['easyweek-booking-notice']],
          '#value' => $this->t('EasyWeek Booking: set your booking link in the settings or in the block itself.'),
        ];
      }
      return $build;
    }

    $build['form'] = [
      '#theme' => 'easyweek_booking_form',
      '#display' => $this->configuration['type'],
      '#url' => $url,
      '#title' => $this->configuration['title'],
      '#width' => $this->configuration['width'],
      '#height' => $this->configuration['height'],
      '#text' => $this->configuration['text'],
      // The widget opens the site link only, so a link of its own stays plain.
      '#link_class' => $site_url_valid && $url === $site_url ? BookingLink::TRIGGER_CLASS : BookingLink::LINK_CLASS,
      // The loader of the site-wide link wins, so a page loads it only once.
      '#attached' => [
        'html_head' => [
          BookingLink::loaderHeadItem($site_url_valid ? $site_url : $url),
        ],
      ],
    ];

    return $build;
  }

  /**
   * Builds #states that show and require a field only where it is used.
   *
   * @param string $name
   *   The name of the field.
   *
   * @return array
   *   The #states value.
   */
  protected function statesOf(string $name): array {
    $conditions = [];
    foreach (self::FIELDS as $type => $fields) {
      if (in_array($name, $fields, TRUE)) {
        if ($conditions) {
          $conditions[] = 'or';
        }
        $conditions[] = [':input[name="settings[type]"]' => ['value' => $type]];
      }
    }

    return ['visible' => $conditions, 'required' => $conditions];
  }

}
