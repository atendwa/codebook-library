---
title: From a folder to a page
summary: How books are found, and when their pages are made.
kind: feature
needs: [what-it-is]
---

```codebook
show: app/Library.php#Library
focus: depth
focus: exclude(self::SKIP)
focus: Cache::forever
focus: $number
```

A book is a `book.json` in a folder `.codebook` or `docs/codebook`, at most six folders deep. If two have the same short name, the second gets a number
behind it. Folders in `SKIP` are left out. One is `.claude`: agents keep other checkouts of a project there, and its book would be on the shelf twice.
`ignoreDotFiles(false)` is needed because `.codebook` is itself a hidden folder. The numbers follow the order of the folders, so they can change when a book is added before them.

The book itself says what its project is, with `type` and `public` in `book.json`. Nothing is guessed from the code: a book without a `type`, or with one that
`TYPES` does not have, gets no tag and is only in the tab All. The tabs and the search run in the browser, over the text that is on the cards. They do not
look inside chapters.

What somebody has read is only in their browser, so PHP cannot count it. The script of Codebook reads it, writes `data-progress` on each card and sends the event
`progress`. The shelf listens to that and fills the tabs "To read" and "Read". With a Codebook that is too old for this, every book stays under "To read".

## The colours of the covers

```codebook
show: app/Library.php#Library.hues
focus: 137.508
```

A colour belongs to a family, not to a book. Projects are family when they share a folder of their own, such as `work/shop/till` and `work/shop/kitchen`, or
the first word of their name, such as `erp-setup` and `erp-su`. The names of frameworks in front do not count. The colours follow the order on the shelf, so a new
family changes the ones behind it. The `color` in `book.json` does nothing here.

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
