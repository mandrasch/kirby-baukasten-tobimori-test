# Conversion to DDEV

This document lists the changes that make the project runnable with DDEV.

## DDEV configuration

- Added the file `.ddev/config.yaml`.
- The file sets `type: php` and `docroot: public`.
- The file sets `webserver_type: apache-fpm`. Apache reads the project `.htaccess` file.
- The file sets `php_version: "8.5"`. The file `composer.json` requires PHP 8.5.
- The file sets `nodejs_version: "24"`. The file `.nvmrc` specifies Node.js 24.
- The file sets `omit_containers: [db]`. The project does not use a database server.
- The file exposes the Vite port 5173.
- No custom DDEV YAML files are added.

## Environment

- Changed `scripts/setup.sh` to set `APP_URL` in `.env` when `IS_DDEV_PROJECT` is `true`.
- The script uses `DDEV_PRIMARY_URL`.
- A change to `.env` needs no DDEV restart.

## pnpm

- Added the DDEV pnpm add-on.
- The add-on provides the command `ddev pnpm`.
- The add-on installs pnpm in the web container.

## Vite

- Changed `vite.config.ts` to detect DDEV with `IS_DDEV_PROJECT`.
- In DDEV, Vite listens on `0.0.0.0:5173`.
- In DDEV, Vite sets the origin to the DDEV URL with port 5173.
- In DDEV, Vite allows the DDEV host name and CORS requests from the DDEV domain.
- In DDEV, Vite does not start the PHP server.
- In DDEV, Vite does not proxy PHP requests.
- The Laravel Vite plugin writes the Vite URL to `public/hot`. Kirby loads the assets from Vite.
- Without DDEV, the original behavior is unchanged.

## Kirby CLI

- Changed `vite.config.ts` to run `php vendor/bin/kirby types:create --force`.
- Changed the `types` script in `package.json` to run `php vendor/bin/kirby types:create --force`.
- In DDEV, the manual command is `ddev php vendor/bin/kirby types:create --force`.
