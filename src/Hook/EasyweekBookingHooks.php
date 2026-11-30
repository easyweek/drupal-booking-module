<?php

declare(strict_types=1);

namespace Drupal\easyweek_booking\Hook;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Render\Markup;
use Drupal\Core\Routing\AdminContext;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;
use Drupal\easyweek_booking\BookingLink;

/**
 * Hook implementations for EasyWeek Booking.
 */
class EasyweekBookingHooks {

  use StringTranslationTrait;

  public function __construct(
    protected ConfigFactoryInterface $configFactory,
    protected AdminContext $adminContext,
  ) {}

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    switch ($route_name) {
      case 'help.page.easyweek_booking':
        $output = '<h2>' . $this->t('About') . '</h2>';
        $output .= '<p>' . $this->t('EasyWeek Booking adds the online booking form of <a href=":easyweek">EasyWeek</a> to your site. Clients pick a service, a specialist and a free time and book without leaving your site.', [
          ':easyweek' => 'https://easyweek.io/business',
        ]) . '</p>';
        $output .= '<h2>' . $this->t('Uses') . '</h2>';
        $output .= '<dl>';
        $output .= '<dt>' . $this->t('Floating button') . '</dt>';
        $output .= '<dd>' . $this->t('Paste your booking link on the <a href=":settings">EasyWeek Booking settings page</a>. The booking button then shows in the corner of every page, and a click opens the booking form on top of the page.', [
          ':settings' => Url::fromRoute('easyweek_booking.settings')->toString(),
        ]) . '</dd>';
        $output .= '<dt>' . $this->t('Booking form inside a page') . '</dt>';
        $output .= '<dd>' . $this->t('Place the block <em>EasyWeek booking form</em> in a region of your theme. It shows the booking form inside the page, over the full height of the screen, or as a link that opens the booking form.') . '</dd>';
        $output .= '<dt>' . $this->t('Your own buttons and links') . '</dt>';
        $output .= '<dd>' . $this->t('Any element with the class <code>easyweek-booking-button</code> opens the booking form, for example a menu link.') . '</dd>';
        $output .= '</dl>';
        return $output;

      case 'easyweek_booking.settings':
        return '<p>' . $this->t('The booking button shows on every page once the booking link is saved. To show the booking form inside a page, place the block <em>EasyWeek booking form</em>.') . '</p>';
    }

    return NULL;
  }

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme(): array {
    return [
      'easyweek_booking_form' => [
        'variables' => [
          'display' => NULL,
          'url' => NULL,
          'title' => NULL,
          'width' => NULL,
          'height' => NULL,
          'text' => NULL,
          'link_class' => NULL,
        ],
      ],
    ];
  }

  /**
   * Implements hook_page_attachments().
   */
  #[Hook('page_attachments')]
  public function pageAttachments(array &$attachments): void {
    $settings = $this->configFactory->get('easyweek_booking.settings');

    // The route decides whether this is an admin page, which never gets the
    // widget.
    CacheableMetadata::createFromRenderArray($attachments)
      ->addCacheableDependency($settings)
      ->addCacheContexts(['route.name'])
      ->applyTo($attachments);

    if ($this->adminContext->isAdminRoute()) {
      return;
    }

    $url = $settings->get('url');
    if (!is_string($url) || !BookingLink::isValid($url)) {
      return;
    }

    $options = ['url' => $url, 'trigger' => '.' . BookingLink::TRIGGER_CLASS];
    if ($settings->get('floating_button')) {
      $options['button'] = [
        'text' => $settings->get('button_text'),
        'showText' => $settings->get('show_text'),
        'position' => $settings->get('position'),
      ];
      $background = $settings->get('button_background');
      if (is_string($background) && $background !== '') {
        $options['button']['background'] = $background;
      }
    }

    $attachments['#attached']['html_head'][] = BookingLink::loaderHeadItem($url);
    $attachments['#attached']['html_head'][] = [
      [
        '#tag' => 'script',
        // Json::encode() escapes the characters that could end the script.
        // The deferred loader has run by the time DOMContentLoaded fires.
        '#value' => Markup::create('document.addEventListener("DOMContentLoaded", function () { window.easyweekBooking = new EasyWeekWidget(' . Json::encode($options) . '); });'),
        // Right after the loader.
        '#weight' => 2,
      ],
      'easyweek_booking_init',
    ];
  }

}
