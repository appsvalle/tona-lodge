# Tona Lodge — website and Android

[![Source checks](https://github.com/appsvalle/tona-lodge/actions/workflows/checks.yml/badge.svg)](https://github.com/appsvalle/tona-lodge/actions/workflows/checks.yml)

A responsive WordPress lodge website and a compact Android companion, developed by **AppsValle / ValleSites**. The website presents stays, local experiences, a founder profile and an attributed press archive. Private stay enquiries remain available to authorised staff in WordPress.

[Live website](https://tonalodge.org/) · [Website setup](docs/WEBSITE.md) · [Android build](docs/ANDROID.md) · [Security](SECURITY.md)

## A visitor-to-host workflow

- Explore accommodation, photographs, experiences and practical travel information.
- Send a stay enquiry with travel dates, group size and a reply contact.
- Receive a reference; an enquiry is clearly distinguished from a confirmed booking.
- Let authorised staff follow up in WordPress, with saved enquiries even when email delivery fails.
- Browse press summaries with original publishers, dates and source links.
- Use the Android app for the live website, enquiries and existing WordPress manager sign-in.

Only **Tona Lodge** is represented. This project does not include or manage a separate annex institution.

## Fictional demo

The repository contains invented page content, a fictional founder and publication, reserved example contacts, and original SVG placeholder artwork. It does **not** contain real lodge photographs, customer enquiries, member/guest records, database exports, site backups or production configuration. Screenshots below show that fictional local demo, not the operational site.

![Desktop fictional demo](docs/screenshots/website-desktop.jpg)

<p><img src="docs/screenshots/website-mobile.jpg" alt="Fictional website demo at phone width" width="300"> <img src="docs/screenshots/enquiry-mobile.jpg" alt="Fictional enquiry form at phone width" width="300"></p>

## Repository layout

| Folder | Contents |
|---|---|
| `website/tona-lodge` | WordPress theme source with original SVG demo artwork |
| `android` | Java Android app and unsigned build script |
| `demo` | Local-only fictional content seeder and optional email/network safety plugin |
| `tests` | Source hygiene checks and exact-origin URL policy tests |
| `docs` | Setup, build instructions and fictional demo screenshots |

## Quick start

Use a **disposable local WordPress installation**, not an existing production database. Copy `website/tona-lodge` into `wp-content/themes`, activate it, and follow [the demo instructions](docs/WEBSITE.md). The demo seeder refuses non-local hosts and refuses to overwrite pages it did not create.

Build the Android source with JDK 17+ and Android SDK tools:

```sh
export ANDROID_PLATFORM=android-36
export ANDROID_BUILD_TOOLS=36.0.0
bash android/build.sh
```

The output is unsigned. Building does not locate, read or create a signing key. See [Android instructions](docs/ANDROID.md) for private release signing.

## Checks and practical limits

Automatic GitHub checks lint PHP, scan source for forbidden private/build files, test exact-origin URL handling without network requests, and compile an unsigned Android APK. They do not deploy the site, publish an APK, access a mailbox, request production credentials or edit live records.

The Android app is a native navigation shell around the live website; internet is required. Management permissions come from WordPress, and installing the app grants no new role. The repository does not provide offline reservations, online payments or a Google sign-in integration. Authenticated manager actions still require phone acceptance testing with an authorised account.

## Licences

- Website code and bundled demo SVG illustrations: [GPL-2.0-or-later](website/tona-lodge/LICENSE).
- Android code: [Apache-2.0](android/LICENSE).
- Names, logos, trademarks, operational photographs and editorial content are outside these software licences. No operational photographs or press articles are distributed here. The placeholder illustrations and fictional seed text are included for demonstration.

Public source is maintained separately from the live installation. Changes here do not automatically change Tona Lodge or any other AppsValle site.
