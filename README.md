Google Web Scraper (Keywords Rank)

Small PHP app that reads a list of keywords and domains and checks Google SERPs to find if/where your domains appear for each keyword.

## Quick overview

- Upload two CSV files (keywords and domains) or drop them into the project folders. The scraper will run a Google search for each keyword, parse the SERP and record whether each domain from your list appears in the search results and at which position.

## Important — use a proxy

Google aggressively blocks automated scraping from a single IP address. To reliably run this scraper you should use a proxy server or a rotating proxy pool (residential proxies are recommended). Without a proxy you will quickly hit captchas or blocks and the crawler will stop returning useful results.

Where to configure proxies in this project:

- Open `application/models/model_se_query.php` and set the proxy options near the top of the `ModelSeQuery` class:
	- `$proxyIp` — proxy host or IP
	- `$proxyPort` — proxy port
	- `$proxyUserPass` — optional username:password for authenticated proxies
	- `$SOCKS5` — set to `true` if your proxy is a SOCKS5 proxy

Example (edit `ModelSeQuery` source directly):

```php
// application/models/model_se_query.php
private $proxyIp = '1.2.3.4';
private $proxyPort = '3128';
private $proxyUserPass = 'username:password'; // or '' if none
private $SOCKS5 = false; // true for SOCKS5 proxies
```

Use a proxy provider that supports frequent IP rotation. If you only have a single data-center IP the scraper will be blocked quickly.

## Server requirements

- PHP 5.x or higher (the code was written for PHP 5/7 era).
- cURL PHP extension enabled.
- MySQL / MariaDB (or compatible) and PDO available.
- Webserver (Apache, Nginx, IIS) or a local stack (XAMPP, Laragon, etc.).

## Deployment / installation

1. Create a MySQL database (e.g. `keywords_rank`).
2. Edit DB credentials in `config/database/database.php`.
3. Import the SQL schema: `application/database/create_tables.sql`.
4. Upload the project files to your server document root (or run locally under Laragon/XAMPP).
5. Ensure the webserver/PHP process can read/write to the project directories used for uploaded CSVs (the `keywords/` and `domains/` folders) and any temporary directories the app creates.
6. (Optional) Configure proxy settings as described above.

## How to use

Workflow (2 options):

1) Upload via web UI

	- Open the app in your browser.
	- Upload two CSV files using the UI: `keywords.csv` and `domains.csv` (see formats below).
	- Click the "Start Scraper" button.
	- The script will query Google for each keyword and check whether the domains are present in the results. Results (found / not found and rank) are saved to the database and shown in the UI.

2) Place files directly on the server

	- Put `keywords.csv` into the `keywords/` folder in the project root and `domains.csv` into the `domains/` folder.
	- Start the scraper from the UI (it will pick up the files from the folders).

Notes:

- The scraper reads CSV lines one-per-entry. `keywords.csv` should contain one keyword per line (first column). `domains.csv` should contain one domain or URL per line (first column).
- Example `keywords.csv`:

```
red widgets
buy blue widgets
best green widgets online
```

- Example `domains.csv`:

```
https://example.com
http://shop.example.org/category
```

## Where results are stored

- Results are recorded into your configured database. See `application/models/model_database.php` for the table and insert logic. Use the SQL file `application/database/create_tables.sql` to create the needed tables.

## Troubleshooting & tips

- If Google returns captchas or empty output, enable / configure a proxy that rotates IPs.
- Make sure `curl` supports the proxy types you need (HTTP, HTTPS, SOCKS5).
- Confirm `allow_url_fopen` is not required for this script; it uses cURL.
- If uploads fail, check folder permissions and PHP `upload_max_filesize` and `post_max_size` settings.

## Legal / Responsible use

This project performs automated requests to Google. Make sure you use it responsibly and in accordance with the terms of service of the target site and applicable laws. Consider using the official APIs when possible.

## Contact / Notes

The original author and code comments are preserved in the `application/` folder. If you want help adding proxy rotation or integrating a paid proxy provider, I can suggest changes or add a small helper to load proxy lists from a file.

---
Last edited: updated README with proxy and usage instructions.