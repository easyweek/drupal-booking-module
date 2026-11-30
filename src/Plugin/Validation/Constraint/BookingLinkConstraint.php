<?php

declare(strict_types=1);

namespace Drupal\easyweek_booking\Plugin\Validation\Constraint;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Validation\Attribute\Constraint;
use Symfony\Component\Validator\Constraint as SymfonyConstraint;

/**
 * Checks that a value is empty or an https booking link.
 */
#[Constraint(
  id: 'EasyweekBookingLink',
  label: new TranslatableMarkup('EasyWeek booking link', [], ['context' => 'Validation']),
)]
class BookingLinkConstraint extends SymfonyConstraint {

  /**
   * The message shown when the value is not an https link.
   */
  public string $message = 'The booking link must start with https://, for example https://booking.easyweek.io/your-company.';

}
