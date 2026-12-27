#!/bin/bash
set -euo pipefail
cd "$(dirname "$0")"
export JAVA_HOME="${JAVA_HOME:-/Applications/Android Studio.app/Contents/jbr/Contents/Home}"
SDK="${ANDROID_HOME:-$HOME/Library/Android/sdk}"
TOOLS="$SDK/build-tools/${ANDROID_BUILD_TOOLS:-37.0.0}"
ANDROID_JAR="$SDK/platforms/${ANDROID_PLATFORM:-android-37.0}/android.jar"
mkdir -p build/classes build/dex dist
"$TOOLS/aapt2" compile --dir res -o build/resources.zip
"$TOOLS/aapt2" link -I "$ANDROID_JAR" --manifest AndroidManifest.xml --java build -o build/resources.apk build/resources.zip
"$JAVA_HOME/bin/javac" --release 8 -encoding UTF-8 -classpath "$ANDROID_JAR" -d build/classes $(find src build/org -name '*.java')
"$JAVA_HOME/bin/jar" cf build/app.jar -C build/classes .
"$TOOLS/d8" --min-api 26 --lib "$ANDROID_JAR" --output build/dex build/app.jar
cp build/resources.apk build/unsigned.apk
(cd build/dex && zip -q ../unsigned.apk classes.dex)
"$TOOLS/zipalign" -f 4 build/unsigned.apk build/aligned.apk
cp build/aligned.apk dist/Tona-Lodge-1.0.0-unsigned.apk
echo "Built unsigned APK. No signing key read or created."
