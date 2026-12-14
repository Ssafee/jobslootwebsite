# JobsLoot landing page

This site uses CodeIgniter 4 and PHP 8.2 or newer. Install Composer dependencies and start the local server from this directory.

```sh
composer install --no-dev
php spark serve
```

Edit `app/Views/landing.php` for the page and `public/assets/landing.css` for its styles. On a PHP host, set the document root to `public/` and configure `app.baseURL` for your domain.

The footer links to the privacy policy, data deletion and terms pages. Their content lives in `app/Views/policies/`. Configure verified launch destinations using `website.webUrl`, `website.androidUrl` and `website.iosUrl` in the site’s local .env. Each empty value enables a platform-specific support email link.

Sites serves a static export of all four CI4 pages. Regenerate it after editing the view or its assets.

```sh
php spark site:export
```
