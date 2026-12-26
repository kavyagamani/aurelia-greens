# Aurelia Greens — Whitefield, Bengaluru

A standalone, responsive real-estate landing page concept built with PHP 8.1+, semantic HTML5, CSS3 and vanilla JavaScript. PHP includes provide the shared header and footer. There are no framework, database, Composer or npm dependencies.

> **Concept / demo notice:** Aurelia Greens is presented as an illustrative design concept, not a verified or active property listing. The residence plans, amenities, lifestyle copy, location map and all property descriptions are conceptual. No price, area, approval, RERA registration, live availability, customer testimonial, specific nearby site, travel time, booking or appointment is claimed.

## Run locally

1. Install PHP 8.1 or newer.
2. From this project directory, start the built-in PHP server:

   ```sh
   php -S localhost:8000
   ```

3. Open [http://localhost:8000](http://localhost:8000) in a browser.

PHP sessions are enabled by the built-in server and are used for CSRF protection. Submitted enquiries are validated on the server, but the demo does not send or store personal information, email, or WhatsApp messages.

## Project structure

```text
.
├── assets/
│   ├── css/style.css
│   └── js/main.js
├── includes/
│   ├── footer.php
│   └── header.php
├── index.php
├── process-form.php
└── .gitignore
```

## Features

- Sticky, responsive navigation with a keyboard-operable mobile menu.
- Split image-and-copy hero, concept highlights, residence selector, illustrative layouts, amenity cards, image gallery and lightbox, neighbourhood context, lifestyle section, FAQ and contact form.
- The residence selector supports `2 BHK`, `3 BHK` and `3 BHK + Study`; its enquiry buttons preselect the corresponding contact-form preference.
- PHP form handling validates a session CSRF token, full name, email, mobile number, residence preference and optional message. On validation failure, sanitized values remain editable in the retry form and output is escaped.
- Successful validation is explicitly a demo. No details are transmitted or persisted.
- Smooth anchor navigation, scroll reveals, interactive FAQ, image controls, a back-to-top link and reduced-motion support.
- Responsive CSS Grid/Flexbox layouts, touch-sized mobile actions and lazy loading for non-hero images.

## Image and font sources

No original property images were supplied. The page uses remote illustrative stock photographs from [Unsplash](https://unsplash.com/) via `images.unsplash.com`; they are not photographs of an Aurelia Greens property. Review individual image terms and attribution requirements before publishing. The font families are Playfair Display and Manrope from [Google Fonts](https://fonts.google.com/), with local system-font fallbacks. No third-party JavaScript library is used.

## Validation

Syntax checks:

```sh
php -l index.php
php -l includes/header.php
php -l includes/footer.php
php -l process-form.php
node --check assets/js/main.js
```

Run the local server and submit the contact form to test both server-side validation and the demo success response. Invalid submissions return the contact values alongside correction guidance.
