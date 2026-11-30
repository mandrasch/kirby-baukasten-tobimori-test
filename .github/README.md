![Kirby 4 Baukasten Banner by Johann Schopplich](/.github/banner.png)

# Kirby Baukasten

An opinionated, supercharged version of the Kirby Plainkit used internally at [Love & Kindness](https://andkindness.com) for our clients' sites, with preconfigured tooling and plugins.

If you're not interested in all of my frontend opinions, you can use [composerkit](https://github.com/getkirby/composerkit/tree/main), which is essentially a simpler version with _only_ Composer and the public & data folder setup.

> [!NOTE]
> While Kirby Baukasten is open source & used in production as base for my own projects, it's not properly versioned, and I'm not offering support for it. Instead, it should serve as a reference or guide for implementing certain best practices in your own starterkit.

## Requirements

- [mise](https://mise.jdx.dev/)

## Usage

1. Install the project tools and dependencies

```sh
mise install
mise run setup
```

This installs PHP 8.5.12 with Composer, the Kirby CLI, Node.js 24, pnpm 12.16.1, and the project dependencies, and builds the assets. It also creates `.env` from `.env.example` if the file does not exist and sets `CONTENT_SALT` to a random value if it is empty.

2. Configure the environment file

```sh
$EDITOR .env
```

3. Create required pages

```sh
mkdir -p data/storage/content/0_home && printf 'Title: Home\n\n----\n\nUuid: home\n' > data/storage/content/0_home/home.de.txt
mkdir -p data/storage/content/images && printf 'Uuid: images\n' > data/storage/content/images/images.de.txt
mkdir -p data/storage/content/error && printf 'Title: Seite nicht gefunden\n\n----\n\nUuid: error\n' > data/storage/content/error/error.de.txt

# optional
mkdir -p data/storage/content/files && printf 'Uuid: files\n' > data/storage/content/files/files.de.txt
```

4. Start the dev server.

```sh
pnpm run dev
```

## Install/run with DDEV

You can run the project with DDEV. You do not need mise.

Requirements: [DDEV](https://ddev.com/) and Docker.

1. Start DDEV.

```sh
ddev start
```

This builds the web container with the included pnpm add-on.

2. Install the dependencies and build the assets.

```sh
ddev exec bash scripts/setup.sh
```

This installs the Composer and pnpm dependencies, builds the site and Panel assets, creates `.env`, sets `CONTENT_SALT`, and sets `APP_URL` to the DDEV URL.

3. Create the required pages.

```sh
ddev exec bash -c '
mkdir -p data/storage/content/0_home
printf "Title: Home\n\n----\n\nUuid: home\n" > data/storage/content/0_home/home.de.txt
mkdir -p data/storage/content/images
printf "Uuid: images\n" > data/storage/content/images/images.de.txt
mkdir -p data/storage/content/error
printf "Title: Seite nicht gefunden\n\n----\n\nUuid: error\n" > data/storage/content/error/error.de.txt
'
```

Optional:

```sh
ddev exec bash -c '
mkdir -p data/storage/content/files
printf "Uuid: files\n" > data/storage/content/files/files.de.txt
'
```

4. Start Vite.

```sh
ddev pnpm dev
```

5. Open [https://kirby-baukasten-tobimori-test.ddev.site](https://kirby-baukasten-tobimori-test.ddev.site). The Panel is at [https://kirby-baukasten-tobimori-test.ddev.site/panel](https://kirby-baukasten-tobimori-test.ddev.site/panel).

Keep `ddev pnpm dev` open while you develop. Stop it with `Ctrl+C`.

The setup script sets `APP_URL` in `.env` when it runs in DDEV. You do not need a DDEV restart to change `.env`. Change `APP_URL` back to `http://localhost:3000` if you switch to the native setup.

To set optional values in `.env`, such as mail credentials or API keys, run `ddev exec nano .env`. This step is optional.

The project name is set in `.ddev/config.yaml`. Change `name` if you run more than one copy of the project. After a `ddev restart`, run `ddev exec bash scripts/setup.sh` again to update `APP_URL` in `.env`.

If you change a blueprint, the type generation runs automatically. To run it manually, use `ddev php vendor/bin/kirby types:create --force`.

## License

[MIT License](.github/LICENSE) © 2021-2026 [Tobias Möritz](https://github.com/tobimori)

Thanks to [Johann](https://github.com/johannschopplich) for the cute banner gecko!
