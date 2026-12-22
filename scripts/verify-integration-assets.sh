#!/usr/bin/env bash
# Read-only deployment smoke check. Run from the repository root.
set -euo pipefail
base="${1:?Usage: bash scripts/verify-integration-assets.sh https://erp.example.com}"
base="${base%/}"
[[ "$base" =~ ^https?:// ]] || { echo 'Expected an HTTP(S) base URL.' >&2; exit 2; }
[[ -f artisan ]] || { echo 'Run from ERP repository root.' >&2; exit 2; }
tmp="$(mktemp -d)"
trap 'rm -rf -- "$tmp"' EXIT
assets=(
  kan-einvoice/einvoice.css
  kan-einvoice/settings.js
  kan-einvoice/kan-einvoice-navigation-v4.css
  kan-eway/eway.css
  kan-eway/eway.js
  kan-residency/workspace.css
  kan-residency/workspace.js
)
failed=0
for path in "${assets[@]}"; do
  if [[ ! -s "public/$path" ]]; then
    printf 'FAIL %s: deployed file absent or empty\n' "$path"
    failed=1; continue
  fi
  if ! result="$(curl -sS --max-time 20 -o "$tmp/body" -w '%{http_code} %{content_type}' "$base/$path")"; then
    printf 'FAIL %s: request failed\n' "$path"
    failed=1; continue
  fi
  case "$path" in
    *.css) expected='^200[[:space:]]+text/css([[:space:];]|$)' ;;
    *.js) expected='^200[[:space:]]+(text|application)/(javascript|x-javascript|ecmascript)([[:space:];]|$)' ;;
  esac
  if [[ ! "$result" =~ $expected ]] || ! cmp -s "public/$path" "$tmp/body"; then
    printf 'FAIL %s: %s (status, MIME or bytes differ)\n' "$path" "$result"
    failed=1
  else
    printf 'PASS %s: %s (matches deployed bytes)\n' "$path" "$result"
  fi
done
if (( failed )); then
  echo 'INTEGRATION ASSETS NOT VERIFIED' >&2
  exit 1
fi
echo 'INTEGRATION ASSETS VERIFIED'
