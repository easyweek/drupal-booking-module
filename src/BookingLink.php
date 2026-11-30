<?php

declare(strict_types=1);

namespace Drupal\easyweek_booking;

/**
 * Checks booking links and builds the widget loader that belongs to them.
 */
final class BookingLink {

  /**
   * Key of the loader in html_head, so that a page gets it only once.
   */
  public const LOADER_KEY = 'easyweek_booking_loader';

  /**
   * Class of our own elements that open the booking form on click.
   */
  public const TRIGGER_CLASS = 'easyweek-booking-button';

  /**
   * Class of a link that leads to a booking page of its own.
   */
  public const LINK_CLASS = 'easyweek-booking-link';

  /**
   * Checks that a value is an https booking link.
   *
   * @param string $url
   *   The value to check.
   *
   * @return bool
   *   TRUE if the value parses to the scheme https and a host.
   */
  public static function isValid(string $url): bool {
    $parts = parse_url($url);

    return is_array($parts) && isset($parts['scheme'], $parts['host']) && $parts['scheme'] === 'https';
  }

  /**
   * Returns the address of the widget loader for a booking link.
   *
   * @param string $url
   *   A valid booking link, for example
   *   https://booking.easyweek.io/your-company.
   *
   * @return string
   *   The loader address on the host of the booking link.
   */
  public static function loaderUrl(string $url): string {
    if (!self::isValid($url)) {
      throw new \InvalidArgumentException(sprintf('"%s" is not an https booking link.', $url));
    }

    return 'https://' . parse_url($url, PHP_URL_HOST) . '/widget.js';
  }

  /**
   * Builds the html_head attachment that loads the widget.
   *
   * @param string $url
   *   A valid booking link.
   *
   * @return array
   *   An item for #attached html_head: the script element and its key.
   */
  public static function loaderHeadItem(string $url): array {
    return [
      [
        '#tag' => 'script',
        // Deferred: a script in the head must not hold back the page.
        '#attributes' => ['src' => self::loaderUrl($url), 'defer' => TRUE],
        // After the meta tags and preloads of the page.
        '#weight' => 1,
      ],
      self::LOADER_KEY,
    ];
  }

}
