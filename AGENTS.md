# AGENTS.md: EasyWeek Booking Drupal module

## Adding EasyWeek booking to a Drupal site

1. Ask the user for their booking link (EasyWeek account › Integrations and
   Apps › Booking Widget), for example
   `https://booking.easyweek.io/their-company`. Never invent a company name.
1. Install and enable this module: `composer require drupal/easyweek_booking`,
   then `drush en easyweek_booking`.
1. Save the link: Configuration › Web services › EasyWeek Booking, or
   `drush config:set easyweek_booking.settings url https://booking.easyweek.io/their-company`.
   The other keys of `easyweek_booking.settings` are `floating_button`,
   `button_text`, `show_text`, `position` (`right` or `left`) and
   `button_background` (`#rrggbb` or empty).
1. For a booking form inside a page place the block "EasyWeek booking form"
   (plugin `easyweek_booking_form`) in a region: Structure › Block layout. Its
   setting `type` is `embed` (the form inside the page), `page` (the form over
   the full height of the screen) or `button` (a link that opens the form).
1. Do not paste the widget script into the theme as well: the module already
   loads it once per page.

Check: one floating button on the front end, a click opens the booking form,
nothing is added to administration pages, no PHP messages in Reports › Recent
log messages.

## Working on this repository

- `src/Hook/EasyweekBookingHooks.php` holds the hooks (help, theme, page
  attachments). `easyweek_booking.module` only forwards them on Drupal 10,
  which has no hook classes.
- `src/BookingLink.php` checks a booking link and builds the loader: the
  loader host is always the host of the booking link, never a fixed one.
- `src/Form/SettingsForm.php` maps its fields to config with `#config_target`.
  Validation lives in `config/schema/easyweek_booking.schema.yml` and in the
  constraints under `src/Plugin/Validation/Constraint`, so errors show at the
  field.
- `src/Plugin/Block/BookingFormBlock.php` and
  `templates/easyweek-booking-form.html.twig` render the embedded form.
- Every visible string goes through `t()`, a `TranslatableMarkup`, a
  constraint message or a translatable YAML key. Add each new string to
  `translations/easyweek_booking.de.po`.
- No fallbacks: a missing or invalid value is never replaced at runtime.
  Defaults live in `config/install` and in `defaultConfiguration()` of the
  block.
- Escape output through render arrays and Twig, encode the widget options with
  `Json::encode()`.
- Do not copy `widget.js` into the module and do not proxy it.
- Check with `phpcs --standard=Drupal,DrupalPractice`, `phpstan` (with
  `mglaman/phpstan-drupal`) and on a local Drupal, for example the official
  `drupal` Docker image.
