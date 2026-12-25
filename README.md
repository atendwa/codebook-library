# Codebook library

Every [Codebook](https://github.com/atendwa/codebook) on this computer in one place. It looks in `/opt/projects` for `.codebook/book.json`
and shows each book with the code as it is now. The books stay in their projects, and nothing there is changed.

It uses the copy of Codebook next to it, in `../codebook`.

```bash
composer install
cp .env.example .env
docker compose up -d --build
```

Open **http://localhost:4701**. It starts again with Docker. A new book appears by itself, and a page is made again when its code changed.

Projects are somewhere else: `PROJECTS=/other/folder docker compose up -d`, and `LIBRARY_PROJECTS=/other/folder` in `.env`. This app and
`codebook` must be inside that folder.

Tests: `composer test`. They need Node 22 on the computer.
