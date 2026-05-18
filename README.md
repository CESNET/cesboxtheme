# CesBox Theme (cesboxtheme)

CESNET-branded Nextcloud theme package combining CSS injection and template overrides for full visual identity.

## What it does

- **CSS theming**: Injects CESNET color tokens and UI overrides on every page via `Application::boot()`
- **Template override**: Overrides `core/templates/login.php` to present a branded CesBox landing page
- **Complements** the built-in Nextcloud theming app (logo, favicon, colors configured via `occ theming:config`)

## Structure

```
cesboxtheme/
├── appinfo/
│   ├── info.xml            # App metadata, NC 31–33 compatible
│   └── routes.php          # (empty — no custom routes)
├── css/
│   ├── theme.css           # CSS variable tokens
│   ├── overrides.css       # Header, button, focus state overrides
│   └── landing.css         # Login page layout & styling
├── lib/AppInfo/
│   └── Application.php     # Bootstraps CSS on every page load
├── themes/cesboxtheme/     # Template overrides (deploy to /themes/cesboxtheme/)
│   └── core/templates/
│       └── login.php       # Branded login/landing page
├── img/
│   ├── app.svg
│   └── app-dark.svg
└── composer.json
```

## Installation

1. Copy app to Nextcloud apps directory:
   ```bash
   cp -r cesboxtheme /var/www/html/apps/cesboxtheme
   ```

2. Copy theme overrides to themes directory:
   ```bash
   cp -r cesboxtheme/themes/cesboxtheme /var/www/html/themes/cesboxtheme
   ```

3. Enable theme and app:
   ```bash
   php /var/www/html/occ config:system:set theme --value cesboxtheme
   php /var/www/html/occ app:enable cesboxtheme
   ```

4. Clear caches:
   ```bash
   php /var/www/html/occ maintenance:mode --on
   php /var/www/html/occ maintenance:mode --off
   ```

## Theming app integration

This app works alongside the built-in theming app. Configure via `occ`:

```bash
occ theming:config name "CesBox"
occ theming:config url "https://cesbox.cesnet.cz"
occ theming:config slogan "Secure, scalable storage for researchers"
occ theming:config primary_color "#0068A2"
occ theming:config background_color "#FFFFFF"
occ theming:config logo /path/to/logo.svg
occ theming:config logoheader /path/to/logoheader.svg
occ theming:config favicon /path/to/favicon.png
occ theming:config disable-user-theming yes
```

## Docker deployment

Mount both the app and the theme directory:

```yaml
volumes:
  - ./apps-extra/cesbox-theme:/var/www/html/apps/cesboxtheme
  - ./apps-extra/cesbox-theme/themes/cesboxtheme:/var/www/html/themes/cesboxtheme
```

And set in `config.php`:

```php
'theme' => 'cesboxtheme',
```

## Accessibility

- WCAG 2.1 AA compliant colour contrast
- Focus states use `#00A1DE` with 2px offset
- Respects system font preferences

## License

AGPL-3.0-or-later
