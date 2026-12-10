# Hanagariya theme: agent notes

## Layout

- Update pages: `page-templates/update.php`, `template-parts/update.php`, `front-page.php`.
- Rendering: `inc/update.php`. ACF field groups: `inc/acf-fields.php`.
- Styles and scripts: `styles/screen.css`, `js/custom.js`.
- Column color is an ACF color picker (`columns[].color`). It sets `--c` on `.col`, which drives the number badge and accents. Legacy slugs (`orange`, `blue`, `pink`, `green`) still map to theme colors.
- The footer (`.footer`) is hidden on desktop until a column reaches its end. `syncFooter()` in `js/custom.js` toggles `.is-visible`.

## Deploy (production)

Site: https://hanagariya.elicohenator.work/

- Server: SSH alias `do207`, defined in the local `~/.ssh/config`.
- Cloudways app `6811912`, folder `wpketdqswh`. The Cloudways token has no `app_list` scope, so look the app up by hand.
- Theme path on the server: `/home/master/applications/wpketdqswh/public_html/wp-content/themes/hanagariya/`
- The server's `.git` fails with "dubious ownership", so don't `git pull` there. Copy files instead.

Steps:

1. Copy each changed file, relative to the theme root. Use `scp -O`, because the default SFTP mode fails on this host:
   ```
   scp -O "<file>" do207:/home/master/applications/wpketdqswh/public_html/wp-content/themes/hanagariya/<file>
   ```
2. Lint each changed PHP file on the server:
   ```
   ssh do207 "php -l /home/master/applications/wpketdqswh/public_html/wp-content/themes/hanagariya/inc/update.php"
   ```
3. Check the live file with a cache-buster. The domain is proxied through Cloudflare, so purge there if the change doesn't show:
   ```powershell
   (Invoke-WebRequest -UseBasicParsing "https://hanagariya.elicohenator.work/wp-content/themes/hanagariya/styles/screen.css?v=1").Content -match "<string from your change>"
   ```
