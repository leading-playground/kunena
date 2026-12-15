#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
export TZ=UTC
install -m 0644 files_forumlab.xml script.php "$work/"
touch -t 202601010000 "$work/"*
(cd "$work" && zip -q -0 -X forumlab-1.0.0.zip files_forumlab.xml script.php)
mv "$work/forumlab-1.0.0.zip" .
sha256sum forumlab-1.0.0.zip
