#!/usr/bin/env bash
# Destructive initial-component lifecycle gate; disposable GitHub Actions DB only.
set -euo pipefail

if [[ "${GITHUB_ACTIONS:-}" != true || -z "${GITHUB_WORKSPACE:-}" || -z "${MOODLE_ROOT:-}" ]]; then
    echo 'Lifecycle gate requires the disposable GitHub Actions environment.' >&2
    exit 2
fi
if [[ "$MOODLE_ROOT" != "$GITHUB_WORKSPACE/moodle" ]]; then
    echo 'Unexpected Moodle root; lifecycle gate stopped.' >&2
    exit 2
fi
case "${VIDEOLEARNINGTOOL_ROOT:-}" in
    "$MOODLE_ROOT/mod/videolearningtool"|"$MOODLE_ROOT/public/mod/videolearningtool") ;;
    *) echo 'Unexpected Video Learning Tool root; lifecycle gate stopped.' >&2; exit 2 ;;
esac

checker="$GITHUB_WORKSPACE/plugin/.github/lifecycle/site.php"
reportroot="$GITHUB_WORKSPACE/ci-reports/lifecycle"
mkdir -p "$reportroot"
php -l "$checker"
php "$checker" --mode=guard

version="$(sed -n 's/^\$plugin->version = \([0-9][0-9]*\);$/\1/p' "$VIDEOLEARNINGTOOL_ROOT/version.php")"
if [[ ! "$version" =~ ^[0-9]{10}$ ]]; then
    echo 'Cannot read the current component version.' >&2
    exit 2
fi
proof="$reportroot/initial-before.json"
php "$checker" --mode=seed --label=initial --expected="$version" --manifest="$proof"

# 1.0.0 has no earlier versions. Exercise core repeatability on populated data.
# Subsequent releases add an upgrade from the accepted v1.0.0 baseline.
for stage in first repeated; do
    php "$MOODLE_ROOT/admin/cli/upgrade.php" --non-interactive
    php "$checker" --mode=verify --manifest="$proof" | tee "$reportroot/initial-$stage.txt"
    php "$VIDEOLEARNINGTOOL_ROOT/cli/validate.php" --strict
done
firsthash="$(sed -n 's/^Preserved snapshot SHA-256: //p' "$reportroot/initial-first.txt")"
secondhash="$(sed -n 's/^Preserved snapshot SHA-256: //p' "$reportroot/initial-repeated.txt")"
if [[ -z "$firsthash" || "$firsthash" != "$secondhash" ]]; then
    echo 'Repeated core upgrade changed the preserved snapshot.' >&2
    exit 1
fi

php "$MOODLE_ROOT/admin/cli/uninstall_plugins.php" --plugins=mod_videolearningtool --run
php "$checker" --mode=residue --manifest="$proof" | tee "$reportroot/initial-uninstalled.txt"
echo '[PASS] Initial lifecycle: fresh install, populated repeatability and full uninstall.'
