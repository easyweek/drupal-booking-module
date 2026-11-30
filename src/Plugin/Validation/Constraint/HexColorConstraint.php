<?php

declare(strict_types=1);

namespace Drupal\easyweek_booking\Plugin\Validation\Constraint;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Validation\Attribute\Constraint;
use Symfony\Component\Validator\Constraint as SymfonyConstraint;

/**
 * Checks that a value is empty or a hex colour such as #58B44B.
 */
#[Constraint(
  id: 'EasyweekBookingHexColor',
  label: new TranslatableMarkup('EasyWeek button colour', [], ['context' => 'Validation']),
)]
class HexColorConstraint extends SymfonyConstraint {

  /**
   * The message shown when the value is not a hex colour.
   */
  public string $message = 'The button colour must be a hex colour such as #58B44B, or empty.';

}
