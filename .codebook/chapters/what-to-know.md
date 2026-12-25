---
title: What to know before a change
summary: Three rules that look like details and are not.
kind: reference
needs: [from-folder-to-page]
---

## It shows source code

```codebook
show: app/Http/OnlyThisComputer.php#OnlyThisComputer.handle
focus: abort_unless
```

There is no sign-in, because it is meant for one person on their own computer. Two things protect the code: `compose.yaml` opens the port only on
`127.0.0.1`, and this class refuses any other name. The second is not double work: a website can give its own name the address of your computer,
and a browser would then let it read these pages.

> [!security]
> Never put this app on a server. To share one book, use `codebook site`, or a page that has a sign-in.

## The projects are read only

In Docker they are mounted with `ro`, at the **same path** as outside. The path matters: the links that open a file in an editor contain it. Pages are
written to a volume of their own.

## Git is not there

The container has no Git. Codebook then reads the rules of `.gitignore` itself, so that ignored files stay out of the pages. If a file appears that should
not, look at `isIgnored` in Codebook.

```quiz
ask: Somebody wants the shelf at `http://books.test` on their own computer, and gets "403". Why?
right: `OnlyThisComputer` accepts only `localhost` and `127.0.0.1`
wrong: The port is open only for other computers
wrong: Laravel does not know the name in `APP_URL`
why: Other names are refused on purpose. A new one must be added there, knowing what the rule protects against.
```
