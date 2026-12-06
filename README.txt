EFM site: PHP 8 + vanilla JS, flat JSON (no DB, no Composer).
- Open index.html to preview. Upload the whole folder to a PHP host (enquiries need api.php); data/ must be writable.
- Photos: web-sized copies are in assets/img/p (t/ = thumbnails). To swap one, replace the file with the same name, or edit the <img> src in the page.
- Prices are in the HTML (services.html, booking.html); owner email is in inc/config.php and the mailto fallback in assets/js/app.js.
- Gallery codes: data/galleries.json {"CODE":{"club":"..","url":".."}}. Enquiries land in data/bookings.json.
