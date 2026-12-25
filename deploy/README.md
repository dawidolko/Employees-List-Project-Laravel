# The public demo

`employees.dawidolko.pl` runs from this folder: one container of at most 160 MB with nginx, PHP-FPM and one SQLite file. The file is built from `backend/database/seeders/EmployeesSeeder.php` at every start: 3000 made-up employees instead of the 300 000 of the MySQL sample database. No page writes to it, so there is no nightly reset, no database server and nothing to back up.

| File | What it is |
| --- | --- |
| `Dockerfile`, `Dockerfile.dockerignore` | The image, built on the server |
| `nginx.conf`, `nginx-headers.conf`, `php-fpm.conf`, `php.ini`, `start.sh` | What runs in the container |
| `compose.yaml`, `.env.example` | Project `demo-employees`, no published port, the network of the shared nginx |
| `demo.env.example`, `init-env.sh` | The settings, with a key made on the server |
| `release.sh` | Builds a commit, starts it, checks two pages and goes back when they do not answer |
| `employees.dawidolko.pl.conf` | The server block for the shared nginx |

## First start

On the server, in a clone of this repository:

```bash
sudo deploy/init-env.sh
sudo deploy/release.sh main
```

Then point the DNS name at the server, add it to the certificate, copy `employees.dawidolko.pl.conf` to the sites of the shared nginx, test the configuration and reload it.

```bash
curl -sI https://employees.dawidolko.pl/ | grep -iE '^HTTP|x-robots-tag|content-security-policy'
```

## A new version

```bash
sudo git fetch origin
sudo deploy/release.sh origin/main
```

## What the demo does differently

`DEMO_MODE=true` turns on `App\Http\Middleware\DemoMode` (settings in `backend/config/demo.php`):

- A line on every page says that the employees are made up.
- Any request that could change something is refused. The application has none today.
- The contact row of the footer gives way to a link to the source code.
- A PDF file holds up to 100 employees (`EXPORT_PDF_ROWS`) and a visitor can make 10 exports a minute (`EXPORTS_PER_MINUTE`). A CSV file has no limit.
- Search engines are kept out until `DEMO_INDEX=true`.
