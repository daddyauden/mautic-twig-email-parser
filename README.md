# Mautic Twig Email Parser

Mautic plugin that renders [Twig](https://twig.symfony.com/) expressions in an
email's subject and body when Mautic sends the email. It lets you add
conditional text, filters, and other Twig template logic alongside Mautic's
normal email tokens.

The plugin runs during Mautic's `EMAIL_ON_SEND` event, after the usual email
content processing. If an email contains no Twig syntax, it is left unchanged.

## Features

- Renders Twig output in email subjects and bodies.
- Makes recipient data available through the `contact` variable, including
  standard and custom contact fields.
- Makes Mautic's email event tokens available as top-level Twig variables.
- Logs Twig rendering errors to the Mautic log.

Example:

```twig
Hi {{ contact.firstname|default('there') }},
{% if contact.company %}
Thanks for choosing {{ contact.company }}.
{% endif %}
```

In HTML emails, escape values that may contain user-provided text with Twig's
`|e` filter. Automatic escaping is disabled to preserve rendered email markup.

## Requirements

- Mautic 7.x
- PHP dependencies declared by the package: `mautic/core-lib ^7.0` and
  `twig/twig ^3.0`

## Installation

### Composer

For Composer-managed Mautic installations, install Mautic's Composer plugin
installer and this package from the Mautic project root.

If this package is available on Packagist:

```sh
composer require mautic/composer-plugin
composer require daddyauden/mautic-twig-email-parser
```

If installing directly from GitHub before it is available on Packagist, add
the public repository as a VCS source. Replace `dev-main` with a released
version once one is available:

```sh
composer config repositories.twig-email-parser vcs https://github.com/daddyauden/mautic-twig-email-parser.git
composer require mautic/composer-plugin
composer require daddyauden/mautic-twig-email-parser:dev-main
```

The Composer installer places the bundle in Mautic's plugins directory as
`TwigEmailParserBundle`.

### Manual installation

1. Download or clone this repository.
2. Copy the bundle contents into Mautic's plugins directory, preserving the
   directory name `TwigEmailParserBundle`. For example:
   - `docroot/plugins/TwigEmailParserBundle` for common Mautic 7 Docker images.
   - `plugins/TwigEmailParserBundle` when `plugins/` is directly under the
     Mautic application root.
3. From the Mautic application root, clear the cache and reload plugins:

   ```sh
   php bin/console cache:clear
   php bin/console mautic:plugins:reload
   ```

4. In Mautic, open **Settings → Plugins** and select **Install/Upgrade
   Plugins** if the plugin is not already installed.

## Notes

- Twig is rendered when an email is sent; editor previews are not rendered by
  this plugin.
- Twig autoescaping is disabled. Escape untrusted values yourself in HTML
  emails.
- The plugin does not add a settings page or email editor controls.

## License

MIT
