# Android source and build

The app uses native Android Views and a WebView for `https://tonalodge.org/`. Visitors can browse and enquire. Authorised managers use their existing WordPress account; server-side roles govern every private action. Home, Enquire and Manage shortcuts do not grant additional access.

The document picker supports file/photo uploads and downloads to a user-selected location. External HTTPS, telephone and email links open suitable apps. Only INTERNET permission is requested. No analytics SDK, embedded account, password, JavaScript bridge or certificate bypass is included.

## Unsigned build

Requirements: JDK 17+, Android SDK, Python 3, Bash and zip. Set `JAVA_HOME` and `ANDROID_HOME` to your own installations. With API 36 tools:

```sh
export ANDROID_PLATFORM=android-36
export ANDROID_BUILD_TOOLS=36.0.0
bash android/build.sh
```

Local defaults also support the original Android 37 toolchain. Output: `android/dist/Tona-Lodge-1.0.0-unsigned.apk`. Build outputs are ignored by Git.

## URL policy tests

```sh
mkdir -p /tmp/tona-tests
javac -d /tmp/tona-tests android/src/org/tonalodge/app/UrlPolicy.java tests/UrlPolicyTest.java
java -cp /tmp/tona-tests org.tonalodge.app.UrlPolicyTest
```

These tests use invented URLs and never contact the live site.

## Release signing and acceptance

Sign the aligned unsigned APK with the owner's private existing signing identity using Android's `apksigner`. Supply passwords securely from the private build environment; never put them in source or command history. Retain the same identity for future app updates. This repository never reads or creates that identity.

Before releasing an update, test installation, public pages, enquiries, sign-in/sign-out, role restrictions, actual uploads and authenticated downloads on representative phones. Google login is not implemented here. If a TLS warning appears, fix the certificate or DNS issue; never bypass validation.

GitHub checks compile source only. No Play Store upload or live website deployment is configured.
