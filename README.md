# atendwa/codebook-library

[![PHP](https://img.shields.io/packagist/dependency-v/atendwa/codebook-library/php?label=php&color=777BB4)](https://packagist.org/packages/atendwa/codebook-library)
[![Laravel](https://img.shields.io/packagist/dependency-v/atendwa/codebook-library/laravel%2Fframework?label=laravel&color=FF2D20)](https://packagist.org/packages/atendwa/codebook-library)
[![Release](https://img.shields.io/packagist/v/atendwa/codebook-library?label=release&color=007EC6)](https://packagist.org/packages/atendwa/codebook-library)
[![License](https://img.shields.io/packagist/l/atendwa/codebook-library?label=license&color=97CA00)](https://github.com/atendwa/codebook-library/blob/develop/LICENSE.md)
[![Tests](https://github.com/atendwa/codebook-library/actions/workflows/tests.yml/badge.svg?branch=develop)](https://github.com/atendwa/codebook-library/actions/workflows/tests.yml)
[![Quality](https://github.com/atendwa/codebook-library/actions/workflows/quality.yml/badge.svg?branch=develop)](https://github.com/atendwa/codebook-library/actions/workflows/quality.yml)

A small Laravel application that shows every Codebook on your computer in one place.

It looks through the folder with your projects, finds each `.codebook/` made with [Codebook](https://github.com/atendwa/codebook), and shows the books with
the code as it is now. A new book appears by itself. The books stay in their projects, and nothing there is changed. It works for projects in any language,
also those where Codebook itself is not installed.

## Requirements

- Docker, or
- PHP 8.4 or newer, Composer, and Node 22 or newer

## Installation

With Docker:

```bash
git clone https://github.com/atendwa/codebook-library.git && cd codebook-library
echo "PROJECTS=$HOME/projects" > .env                # the folder with your projects
docker compose up -d
```

Open **http://localhost:4701**. It starts again with Docker. To update: `git pull && docker compose up -d --build`.

Without Docker:

```bash
composer create-project atendwa/codebook-library && cd codebook-library
php artisan serve --port=4701
```

## Configuration

With Docker:

| In `.env` | Meaning |
|---|---|
| `PROJECTS` | The folder with your projects, as a full path. It is mounted read only |
| `PORT` | Another port than 4701 |
| `OWNER` | Your user and group, as `id -u` and `id -g` say, when they are not `1000:1000` |

Without Docker, it looks in the folder that holds `codebook-library`. For another one, set `LIBRARY_PROJECTS` in `.env`.

## Usage

The first page has a tab for each kind of project, tabs for what you have read and what is still to read, and a search over names, summaries and folders.
Read a book on paper, or before? **Mark as read** on its card. What you have read is kept in your browser, for `localhost` and `127.0.0.1` apart.

A book says its kind in its `book.json`:

| Field | Meaning |
|---|---|
| `"type"` | `project`, `package` or `mobile`. A book without it is only in the tab All |
| `"public": true` | Anyone can install it, for example from Packagist. The tag then says "Public package" |

- **It is for your own computer.** The pages hold source code, so it answers only to `localhost`, and has no sign-in.
- It looks six folders deep, and skips `.claude` (other checkouts made by agents), `vendor`, `node_modules`, `storage` and `tests`.
- The first visit to a book takes some seconds, because the pages are made then. They are made again when the code or a chapter changed.
- No books yet? [Codebook](https://github.com/atendwa/codebook) says how to make one.

## Testing

```bash
composer test
composer quality                                     # Pint, Rector, Sloppy, PHPStan and Pest
```

How it works is in its own book, `.codebook/`: it is on your shelf when this folder is among your projects.

To try it with your own copy of Codebook, put it in `compose.override.yaml`, which git ignores:

```yaml
services:
  app:
    volumes:
      - ../codebook:/app/vendor/atendwa/codebook:ro
```

## Changelog

See [CHANGELOG.md](https://github.com/atendwa/codebook-library/blob/develop/CHANGELOG.md).

## License

MIT. See [LICENSE.md](https://github.com/atendwa/codebook-library/blob/develop/LICENSE.md).
