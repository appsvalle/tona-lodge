# Local WordPress setup

1. Create a disposable local WordPress site. Use a local host such as `127.0.0.1`, `localhost` or a `.test` domain. PHP 7.4+ is required; PHP 8.2+ is recommended for new development.
2. Copy `website/tona-lodge` to `wp-content/themes/tona-lodge` and activate the theme.
3. Set `WP_ENVIRONMENT_TYPE` to `local` in your private local `wp-config.php`.
4. Copy `demo/local-safety.php` into the local site's `wp-content/mu-plugins` directory. It disables WordPress email and outbound server requests for the fictional demo.
5. From the WordPress root, run `wp eval-file /path/to/this/repository/demo/seed.php`.
6. Open the homepage, `/enquire/` and `/press/`. Fictional contacts use `example.invalid` and a reserved 555-01xx telephone number. External source and APK links in the public edition are intentionally example links.

The seed only changes records it created. It is not a migration tool and never imports a production database. Do not run it on a real site or reuse its fictional contacts operationally.

## Staff editing

- **Pages:** accommodation, story, experiences, directions, founder and privacy copy.
- **Press archive:** summaries, original publisher, source URL and original publication date.
- **Stay enquiries:** private request details and follow-up status.
- **Settings → Tona Lodge:** verified booking email, phone and optional entrance-map link.

An enquiry does not reserve a room or collect payment. Check rates, current facilities, availability, privacy wording, map accuracy and email authentication before operational use.

## Images and downloads

The public theme includes SVG placeholder illustrations. Replace them with assets you have the right to publish and update the image helper as appropriate for your media workflow. Real lodge photographs and live database attachments are deliberately absent. Configure your own APK download destination before promoting an app; the demo's APK link goes to `example.invalid`.
