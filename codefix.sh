#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

php vendor/bin/phpcbf --standard=phpcs.xml
php vendor/bin/phpcs --standard=phpcs.xml
