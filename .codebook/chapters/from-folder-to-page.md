---
title: From a folder to a page
summary: How books are found, and when their pages are made.
kind: feature
needs: [what-it-is]
---

```codebook
show: app/Library.php#Library.books
focus: depth
focus: exclude(self::SKIP)
focus: Cache::forever
focus: $number
```

A book is a `book.json` in a folder `.codebook` or `docs/codebook`, at most six folders deep. If two have the same short name, the second gets a number
behind it. The numbers follow the order of the folders, so they can change when a book is added before them.

## Making the pages

```codebook
show: routes/web.php
focus: $library->find($book)
focus: codebook.
focus: ShowBook
```

The route sets the settings that Codebook would have in a normal project, for this one request, and hands over to
the controller of the package. Codebook compares the code with the pages it has, and makes them again only when something changed. The first visit to a large
project takes some seconds.

## The cache

The search goes through many folders, and one page asks for a style, a script and pictures. So the result is kept, and
[find](app/Library.php#Library.find) searches again only if a book is not in it or its folder is gone. The first page always searches.

```quiz
ask: You add a book to a project and open its address, without visiting the first page. What happens?
right: `find` does not know it, searches again, and shows it
wrong: Page not found, until the cache is cleared
wrong: Page not found, until the first page was opened
why: A name that is not in the cache leads to a new search. Only a book that is in no folder gives "not found".
```
