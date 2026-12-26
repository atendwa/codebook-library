# Codebook library

Every [Codebook](https://github.com/atendwa/codebook) on your computer in one place. It looks through the folder with your projects, finds
each `.codebook/`, and shows the books with the code as it is now. A new book appears by itself. The books stay in their projects, and
nothing there is changed.

It works for projects in any language, also those where Codebook itself is not installed.

## With Docker

Needs only Docker.

```bash
git clone https://github.com/atendwa/codebook-library.git && cd codebook-library
echo "PROJECTS=$HOME/projects" > .env                # the folder with your projects
docker compose up -d
```

Open **http://localhost:4701**. It starts again with Docker.

| In `.env` | Meaning |
|---|---|
| `PROJECTS` | The folder with your projects, as a full path. It is mounted read only |
| `PORT` | Another port than 4701 |
| `OWNER` | Your user and group, as `id -u` and `id -g` say, when they are not `1000:1000` |

To update: `git pull && docker compose up -d --build`.

## Without Docker

Needs PHP 8.3, Composer, and Node 22 or newer.

```bash
composer create-project atendwa/codebook-library && cd codebook-library
php artisan serve --port=4701
```

It looks in the folder that holds `codebook-library`. For another one, set `LIBRARY_PROJECTS` in `.env`.

## Tabs and search

The first page has a tab for each kind of project, and a search over names, summaries and folders. A book says its kind in its `book.json`:

| Field | Meaning |
|---|---|
| `"type"` | `project`, `package` or `mobile`. A book without it is only in the tab All |
| `"public": true` | Anyone can install it, for example from Packagist. The tag then says "Public package" |

## Good to know

- **It is for your own computer.** The pages hold source code, so it answers only to `localhost`, and has no sign-in.
- It looks six folders deep, and skips `.claude` (other checkouts made by agents), `vendor`, `node_modules`, `storage` and `tests`.
- The first visit to a book takes some seconds, because the pages are made then. They are made again when the code or a chapter changed.
- No books yet? [Codebook](https://github.com/atendwa/codebook) says how to make one.

## Work on it

How it works is in its own book, `.codebook/`: it is on your shelf when this folder is among your projects.

`composer test` runs the tests. To try it with your own copy of Codebook, put it in `compose.override.yaml`, which git ignores:

```yaml
services:
  app:
    volumes:
      - ../codebook:/app/vendor/atendwa/codebook:ro
```

## Licence

[MIT](LICENSE)
