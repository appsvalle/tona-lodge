# Security and private information

Do not open a public issue containing passwords, recovery codes, signing keys, customer details, enquiry records, database exports, hosting sessions or server configuration. Use GitHub's private vulnerability-reporting option where available, or contact the repository owner privately.

This repository has no production deployment workflow. Its Actions permissions are read-only. Android builds are unsigned; release signing belongs in an owner-controlled private environment, outside the repository. Never commit `wp-config.php`, environment files, mail-service keys, keystores or private backups.

The Android app accepts only the exact HTTPS website origins for embedded navigation and authenticated downloads. Other supported links open in external apps. It cancels TLS errors, disables mixed content and local file access, uses no JavaScript bridge, and requests only internet permission. WordPress controls user roles. Never distribute shared administrator credentials inside an APK.

The enquiry form uses nonce verification, server-side validation, a honeypot, rate limiting, and request-key duplicate protection. Submitted details are held in a private WordPress post type. Use HTTPS, least-privilege accounts, maintained WordPress/PHP and authenticated mail delivery before production deployment. A successful call to the local mail function is not proof of inbox delivery.

The optional demo safety plugin only applies on local/development environments and local-style hosts. It is for a disposable demonstration and is not a production mail configuration.
