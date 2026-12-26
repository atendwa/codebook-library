---
title: What it is
summary: Two classes, a few routes, and no data of its own.
kind: introduction
---

Books live in their projects. Somebody with ten projects wants one address for all of them, also for projects that are not PHP. That is all this app does. It
stores nothing about a book: each visit looks at the folders again.

| You want to change | Go to |
|---|---|
| Which folders count as a book | [Library](app/Library.php#Library) |
| What a card on the first page says | [Book](app/Book.php#Book) |
| The addresses | `routes/web.php` |
| The first page | `resources/views/shelf.blade.php` |
| How a book looks, or what is in it | Not here. That is [Codebook](https://github.com/atendwa/codebook) |

The style, the script and the icons come from the Codebook package too. So a new version of the package can change this app without any work here.

## Run it for development

```bash
composer install
cp .env.example .env
php artisan serve --port=4701
```

It needs PHP 8.4 and Node 22. The projects are looked for in the folder around this one, or in `LIBRARY_PROJECTS`. `composer test` takes a few seconds.

There is no database, no queue and no assets to build. Keep it that way: people install it to read, not to look after.
