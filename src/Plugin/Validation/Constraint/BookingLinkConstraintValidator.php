<?php

declare(strict_types=1);

namespace Drupal\easyweek_booking\Plugin\Validation\Constraint;

use Drupal\easyweek_booking\BookingLink;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * Validates the EasyweekBookingLink constraint.
 */
class BookingLinkConstraintValidator extends ConstraintValidator {

  /**
   * {@inheritdoc}
   */
  public function validate(mixed $value, Constraint $constraint): void {
    assert($constraint instanceof BookingLinkConstraint);

    // An empty link means that booking is not set up yet.
    if ($value === NULL || $value === '') {
      return;
    }

    if (!is_string($value) || !BookingLink::isValid($value)) {
      $this->context->addViolation($constraint->message);
    }
  }

}
