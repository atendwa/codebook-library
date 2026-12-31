<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Codebooks</title>
<link rel="icon" href="/assets/book.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/style.css">
<script>document.documentElement.dataset.theme = localStorage.getItem('codebook:theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')</script>
<style>
.single main { max-width: 1272px; margin-left: round(down, max(0px, (100% - 1272px) / 2), 24px) }
@@container (min-width: 912px) { .shelf { --cards: 3 } }
/* Whole squares high, also when it wraps, or the cards below leave the lines of the page. A box covers the line on both sides: 49px. */
.shelf-tools { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 23px; width: calc(round(down, 100%, 24px) + 1px); margin: -1px 0 48px -1px }
.shelf-tools .filter { gap: 0; width: calc(round(down, min(100% - 1px, 432px), 24px) + 1px); max-width: none; margin: 0; line-height: 24px }
.shelf-tools .filter input { width: 100%; height: 49px }
.tabs { display: flex; flex-wrap: wrap; gap: 23px 8px; min-width: 0; margin: 0; padding: 0; border: 0 }
.tabs label { position: relative; height: 49px; padding: 0 14px; line-height: 47px; border: 1px solid var(--line); background: var(--raised); color: var(--ink-2); font-size: 16px; cursor: pointer }
.tabs label:hover { border-color: var(--accent-line); color: var(--accent) }
.tabs label:has(:checked) { border-color: var(--accent); background: var(--accent-tint); color: var(--accent-strong); font-weight: 600 }
.tabs label:has(:focus-visible) { outline: 2px solid var(--accent); outline-offset: 2px }
.tabs input { position: absolute; inset: 0; margin: 0; opacity: 0; cursor: pointer }
.shelf-tools .shelf-tabs { display: flex; flex-wrap: wrap; gap: 23px 32px }
.cover small { display: flex; justify-content: space-between; align-items: center; gap: 8px }
.tag { padding: 2px 8px; border: 1px solid rgb(255 255 255 / .4); color: #fff; font-weight: 600 }
</style>
</head>
<body class="single">
{!! file_get_contents("{$assets}/icons.svg") !!}
<main id="main" class="home">
<header class="opening"><h1>Your books</h1><p class="summary">Each one lives in its own project and is checked against the code there.</p></header>
@if ($books->isEmpty())
<p class="empty">No books in {{ config('library.projects') }} yet. In a project, ask your agent to use the skill <code>writing-codebook</code>.</p>
@else
<form class="shelf-tools" role="search" onsubmit="return false">
<div class="shelf-tabs">
<fieldset class="tabs" aria-label="Kind of project">
<label><input type="radio" name="type" value="" checked>All {{ $books->count() }}</label>
@foreach (App\Library::TYPES as $type => $name)
@if ($count = $books->where('type', $type)->count())
<label><input type="radio" name="type" value="{{ $type }}">{{ $name }} {{ $count }}</label>
@endif
@endforeach
</fieldset>
<fieldset class="tabs" aria-label="What you have read">
<label><input type="radio" name="progress" value="" checked>Any</label>
<label><input type="radio" name="progress" value="unread">To read <span id="unread"></span></label>
<label><input type="radio" name="progress" value="read">Read <span id="read"></span></label>
</fieldset>
</div>
<label class="filter"><span>Search</span><input type="search" name="search" autocomplete="off" spellcheck="false"></label>
</form>
<ul class="shelf">
@foreach ($books as $key => $book)
<li class="book" data-type="{{ $book['type'] }}"><a href="/{{ $key }}/index.html"><span class="cover" data-color="own" style="--h: {{ $hues[$book['family']] }}; --c: .13"><small>{{ $book['mode'] === 'documentation' ? 'Documentation' : 'Learn' }}@if ($book['tag'])<span class="tag">{{ $book['tag'] }}</span>@endif</small><b>{{ $book['title'] }}</b></span><div class="meter"><i></i></div><p>{{ $book['summary'] }}</p><p class="book-facts"><span data-book="{{ $book['slug'] }}" data-chapters="{{ count($book['chapters']) }}">{{ count($book['chapters']) }} {{ Str::plural('chapter', count($book['chapters'])) }}</span><span>{{ $book['place'] }}</span>@if (app(App\Library::class)->isBroken($key))<span class="badge changed">Something in it is not true</span>@endif</p></a><button type="button" class="mark" data-mark="{{ $book['slug'] }}" data-title="{{ $book['title'] }}" data-slugs="{{ implode(' ', $book['chapters']) }}"><svg class="icon icon-check" aria-hidden="true"><use href="#i-check"/></svg><span>Mark as read</span></button></li>
@endforeach
</ul>
<p class="empty" id="none" role="status" hidden>No book matches. Try another word or another tab.</p>
<script>
(() => {
  const form = document.querySelector('.shelf-tools')
  const books = [...document.querySelectorAll('.book')]
  const show = () => {
    const isRead = (book) => book.dataset.progress === 'read'
    const read = books.filter(isRead).length
    document.getElementById('read').textContent = read
    document.getElementById('unread').textContent = books.length - read
    const words = form.search.value.toLowerCase().split(/\s+/)
    for (const book of books) {
      const text = book.querySelector('a').textContent.toLowerCase()
      const isOther = form.progress.value && isRead(book) !== (form.progress.value === 'read')
      book.hidden = isOther || (form.type.value && book.dataset.type !== form.type.value) || !words.every((word) => text.includes(word))
    }
    document.getElementById('none').hidden = books.some((book) => !book.hidden)
  }
  form.addEventListener('input', show)
  // The script of Codebook says so when it knows what was read, and after each change.
  document.addEventListener('progress', show)
  // The browser puts back what was chosen when somebody returns from a book.
  addEventListener('pageshow', show)
})()
</script>
@endif
<p class="home-end"><button data-theme><svg class="icon icon-sun" aria-hidden="true"><use href="#i-sun"/></svg><svg class="icon icon-moon" aria-hidden="true"><use href="#i-moon"/></svg><span>Light or dark</span></button></p>
</main>
<script src="/assets/grid.js"></script>
<script src="/assets/app.js" defer></script>
</body>
</html>
