# KAN ERP integration deployment parity

## Root cause

The integration views/partials use `asset('kan-einvoice/...')` and
`asset('kan-eway/...')`. The files exist under `public/` in Git. The local
development `server.php` resolves both bare URLs and `/public/` URLs; the
legacy production project-root `.htaccess` only previously aliased images.
Bare integration asset URLs can therefore be sent to Laravel's front controller
instead of serving the real CSS/JS.

This patch maps only the existing allowlisted integration CSS/JS URLs into
`public/`, before the general front-controller rewrite. It preserves every
Blade template, stylesheet, script, route, database migration and access check.
It assumes the existing Apache-compatible project-root `.htaccess` is active
(as on the reported hosting layout). Standard public-root servers already
serve these paths directly. For Nginx or a host that ignores this file, the
administrator must configure the equivalent static-file mapping.

## Deployment / verification

1. Merge this PR after review, deploy its commit using the normal Git process,
   and confirm the production document root uses this repository's hidden
   `.htaccess`. Do not copy the development `server.php` to production.
2. Run `php artisan config:clear`, `php artisan route:clear`,
   `php artisan view:clear`, `php artisan view:cache`.
3. On production, from the ERP repository directory, run:

   ```bash
   bash scripts/verify-integration-assets.sh https://erp.kaninfos.com
   ```

   This checks response status, content type and exact bytes against the
   deployed files for all seven allowlisted assets. Investigate any failure
   before declaring the release verified (hosting rewrite configuration, CDN,
   wrong document root or stale deployment).
4. In a signed-in browser, hard-refresh and check e-Invoicing region settings,
   approval tabs, e-Invoice register and e-Way Bills. Confirm the Network tab
   has no failed integration assets. Keep the existing connector simulation
   mode; do not turn on live tax submissions for a UI fix.

## Data Residency (separate configuration)

The existing sidebar includes Data Residency if its route is registered,
the feature is enabled, and the signed-in user is explicitly enrolled for
the tenant. The feature is opt-in and defaults to disabled in configuration.
The production owner must verify the numeric user ID and tenant enrollment in
`config/kan_residency.php` against the intended user in the production
database before opting in. The current controller uses numeric authenticated
user IDs, not email-only keys. Do not assume ID values match across databases.

After verifying the authorized membership, set `KAN_RESIDENCY_ENABLED=true`
in production .env (not in Git), clear the config/route/view caches, and
sign in as the enrolled account. Check
`php artisan route:list --name=kan.residency` and
`php artisan migrate:status` for the relevant existing migrations.
Do not rerun unrelated migrations or bypass permission checks. If different
membership is needed, review that as a separate explicit access change.

Data Residency is a configuration/governance workspace; enabling the menu
does not move or replicate live customer data.
