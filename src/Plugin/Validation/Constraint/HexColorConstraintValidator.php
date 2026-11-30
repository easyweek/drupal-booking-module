<?php

declare(strict_types=1);

namespace Drupal\easyweek_booking\Plugin\Validation\Constraint;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * Validates the EasyweekBookingHexColor constraint.
 */
class HexColorConstraintValidator extends ConstraintValidator {

  /**
   * {@inheritdoc}
   */
  public function validate(mixed $value, Constraint $constraint): void {
    assert($constraint instanceof HexColorConstraint);

    // An empty colour keeps the colour of the widget itself.
    if ($value === NULL || $value === '') {
      return;
    }

    if (!is_string($value) || preg_match('/^#[0-9a-fA-F]{6}$/D', $value) !== 1) {
      $this->context->addViolation($constraint->message);
    }
  }

}
