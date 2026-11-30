# drupal.org project page: EasyWeek Booking

Draft for the form at <https://www.drupal.org/project/add> (Module). The
sections follow the
[project page template](https://www.drupal.org/docs/develop/managing-a-drupalorg-theme-module-or-distribution-project/documenting-your-project-0)
of drupal.org. The project page was created with these texts on 2026-12-01:
<https://www.drupal.org/project/easyweek_booking>.

## Form fields

| Field | Value |
| --- | --- |
| Name | EasyWeek Booking |
| Short name | `easyweek_booking` (cannot be changed later; the URL becomes `drupal.org/project/easyweek_booking`) |
| Project type | Full project |
| Maintenance status | Actively maintained |
| Development status | Under active development |
| Module categories | The category for integrations with third-party services, as the form names it |
| Home page (Resources) | <https://easyweek.io/business> |
| Documentation (Resources) | The README.md of the repository |
| Screenshots (Resources) | A page or the images listed under "Images" below |

## Summary

At most 200 characters. It is shown in the Project Browser.

```text
Online appointment booking with EasyWeek: a floating Book now button on every page and a block with the booking form, a full booking page or a booking link.
```

## Description

The Description field takes HTML. The form pre-fills it with a default template:
keep the headings the form shows and paste the texts below under them.

```html
<p>EasyWeek Booking adds the online booking form of <a href="https://easyweek.io/business">EasyWeek</a> to your Drupal site. Clients pick a service, a specialist and a free time and book without leaving your site.</p>

<p>EasyWeek is online booking and business management software for service businesses: beauty salons, barbershops, nail and lash studios, massage and spa, clinics, fitness and yoga studios, schools and rentals. More than 50,000 users run their bookings, clients, payments and reminders in it.</p>

<h3>Features</h3>
<ul>
  <li>A floating "Book now" button on every page that is not an administration page. A click opens the booking form on top of the page. The text, the corner and the colour of the button are settings.</li>
  <li>The block "EasyWeek booking form" shows the booking form inside a page, over the full height of the screen for a separate booking page, or as a link that opens the form.</li>
  <li>Each block can open a location, a service, a specialist, a gift card or a membership straight away: paste the deeper booking link into the block.</li>
  <li>Any element with the class <code>easyweek-booking-button</code> opens the booking form too, for example a menu link.</li>
  <li>The booking script is loaded once per page, from the host of your booking link. No file of the widget is copied into your site.</li>
  <li>The settings are configuration with a schema and validation, so they can be exported and deployed. A change shows on cached pages without clearing caches.</li>
  <li>All texts are translatable. A German translation is included.</li>
</ul>

<h3>Post-installation</h3>
<ol>
  <li>Copy your booking link from your EasyWeek account: <a href="https://my.easyweek.io/apps/widget">Integrations and Apps › Booking Widget</a>. It looks like <code>https://booking.easyweek.io/your-company</code>.</li>
  <li>Paste it in Configuration › Web services › EasyWeek Booking and save. The floating button now shows on your site.</li>
  <li>For a booking form inside a page, go to Structure › Block layout, choose Place block and pick "EasyWeek booking form".</li>
</ol>
<p>The settings page needs the permission "Administer EasyWeek Booking". While the booking link is empty, the module adds nothing to your pages.</p>

<h3>Additional requirements</h3>
<p>An <a href="https://easyweek.io/business/free">EasyWeek account</a>. Online booking is part of every plan, the free one included. The module needs no other modules or libraries.</p>
<p>The booking form and its script load from EasyWeek, the host of your booking link. Terms and policies: <a href="https://easyweek.io/business/terms-and-policies">easyweek.io/business/terms-and-policies</a>, privacy: <a href="https://easyweek.io/business/privacy">easyweek.io/business/privacy</a>.</p>

<h3>Recommended modules/libraries</h3>
<ul>
  <li>Configuration Translation (Drupal core): translate the text of the button on a multilingual site.</li>
  <li><a href="https://www.drupal.org/project/csp">Content-Security-Policy</a>: if your site sends this header, allow the host of your booking link for scripts and frames.</li>
</ul>

<h3>Similar projects</h3>
<ul>
  <li><a href="https://www.drupal.org/project/bee">BEE</a> and <a href="https://www.drupal.org/project/bookable_calendar">Bookable Calendar</a> keep availability and reservations inside Drupal. EasyWeek Booking keeps them in EasyWeek and shows its booking form on your site.</li>
  <li><a href="https://www.drupal.org/project/calendly">Calendly</a> embeds Calendly scheduling pages. EasyWeek Booking does this for EasyWeek.</li>
</ul>

<h3>Supporting this module</h3>
<p>The module is free. It is developed and maintained by <a href="https://easyweek.io/business">EasyWeek</a>. Report bugs and ideas in the issue queue of this project. Questions about your EasyWeek account: <a href="https://support.easyweek.io">support.easyweek.io</a>.</p>

<h3>Community documentation</h3>
<ul>
  <li><a href="https://support.easyweek.io/hc/en-us/articles/19318693889076">Booking widget for developers</a>: every option, method and link format of the widget</li>
  <li><a href="https://github.com/easyweek/widget-example-integration">easyweek/widget-example-integration</a>: every way to install the widget, with a live demo</li>
  <li><a href="https://github.com/easyweek/drupal-booking-module">easyweek/drupal-booking-module</a>: the mirror of this module on GitHub</li>
</ul>
```

## Images

Upload with the Images field of the form. Suggested screenshots, to be taken on
the test site:

1. The floating "Book now" button on a public page with the booking form open.
1. The settings page: Configuration › Web services › EasyWeek Booking.
1. The block "EasyWeek booking form" inside a page.
1. The settings of the block in Block layout.

## Release notes for 1.0.0

```text
First release: settings page, floating booking button on every public page, block "EasyWeek booking form" (the form inside a page, a full booking page or a booking link), German translation.
```
