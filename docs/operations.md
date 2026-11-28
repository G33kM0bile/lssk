# Operations

## Apache checks

```bash
apache2ctl configtest
apache2ctl -S
```

Reload Apache:

```bash
systemctl reload apache2
```

Check listeners:

```bash
ss -ltnp | grep -E ':(80|443)\s'
```

## Development WordPress URLs

```bash
wp --path=/var/www/html/wordpress option get home --allow-root
wp --path=/var/www/html/wordpress option get siteurl --allow-root
```

Expected:

```text
https://dev.lssk.no
https://dev.lssk.no
```

## Reverse-proxy test

```bash
curl -I \
  -H 'Host: dev.lssk.no' \
  -H 'X-Forwarded-Proto: https' \
  http://127.0.0.1/
```

## Backups

Take a database export before migrations or bulk URL changes.

Do not commit database exports or backup archives to this repository.

## robots.txt

WordPress may provide a virtual `robots.txt` when no physical file exists.

Development also has `blog_public=0`, which is a crawler hint rather than an access-control boundary.

## security.txt

A public `/.well-known/security.txt` is planned. It should contain a monitored contact and no sensitive information.

## Production performance — 28 November 2026

Investigated slow first visits on Lab4, CT804. Spot checks showed about 500 MiB of 8 GiB RAM used, no swap use, low CPU usage and zero cgroup OOM events since startup. A cached local homepage response started in approximately 2 ms.

### Deployed changes

- Disabled `theme_preloader` in the `firerangers_options-mods` theme modification. The parent theme waits for the window load event and then adds a one-second delay and a one-second fade.
- Installed [LSSK Frontend Performance](../mu-plugins/lssk-frontend-performance.php) and its [video loader](../mu-plugins/lssk-lazy-video.js) in `/var/www/html/wordpress/wp-content/mu-plugins/`. Deploy both files together.
- Dequeued Logo Showcase Ultimate's `lcg-gutenberg-js` on the public frontend. Version 1.5.1 of Logo Showcase enqueues its editor bundle during block registration, pulling WordPress's editor dependencies into public pages. The administration editor uses its normal scripts.
- Created a streaming-friendly copy of the 123.17-second video, reduced from 58,607,365 bytes at 1920×1080 / 30 fps to 20,020,665 bytes at 1280×720 / 24 fps. Encoding uses H.264, CRF32 and MP4 faststart. FFmpeg was installed from Debian's repositories.
- The homepage video loads when at least 10% is visible and shows a poster beforehand. Browsers without IntersectionObserver load it immediately.
- The plugin transforms rendered content after Elementor, targeting video element `f868e2e` and its original source. Elementor's document and the original attachment are retained. Review this mapping if the video element or source changes.
- Generated files are `wp-content/uploads/2026/11/lssk-range-web-20261128.mp4` and `lssk-range-poster-20261128.jpg`. They are deployment assets outside Git. Include them when copying site uploads.

### Verification and limits

Public homepage HTML included 97 external scripts before the change and 60 afterward, including the new video loader. Browser inspection counted 48 synchronous header scripts before and 3 afterward. Raw HTML and live DOM counts can differ because scripts are inserted at runtime.

The loading overlay and block-editor bundle were absent afterward. In a 1280×720 browser viewport, the initial video had no loaded source and readyState 0. Scrolling to it loaded the optimized URL, reached readyState 4 and played without a media error. The hero slider and sponsor section remained present.

HTTP checks returned 200 for the homepage, Om oss, Kontakt, Kalender and standalone Rabattkoder. The homepage document response was approximately 0.17 seconds. Other sampled responses were 0.7–1.1 seconds. These are document response timings, not full page load or Core Web Vitals measurements. A throttled mobile waterfall and a reproduction of the intermittent ten-second delay remain unmeasured.

WP Super Cache remains active. Sampled static assets had four-hour cache headers. Cloudflare configuration was not changed.

### Rollback

Move `lssk-frontend-performance.php` outside the production mu-plugins directory and clear WP Super Cache. This restores the original video source and public script loading. Re-enable the theme preloader through Firerangers settings if desired.

The preloader state and original homepage content were backed up under `/root/lssk-performance-20261128/` in CT804. The final implementation uses a render filter and the original saved homepage content was restored after testing. Removing the plugin requires no page-content restore.
