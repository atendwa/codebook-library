<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Codebooks</title>
<link rel="icon" href="/assets/book.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/style.css">
<script>document.documentElement.dataset.theme = localStorage.getItem('codebook:theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')</script>
</head>
<body class="single">
{!! file_get_contents("{$assets}/icons.svg") !!}
<main id="main" class="home">
<header class="opening"><h1>Your books</h1><p class="summary">Each one lives in its own project and is checked against the code there.</p></header>
@if ($books->isEmpty())
<p class="empty">No books in {{ config('library.projects') }} yet. In a project, ask your agent to use the skill <code>writing-codebook</code>.</p>
@else
<ul class="shelf">
@foreach ($books as $key => $book)
<li class="book" data-color="{{ $book['color'] }}"><a href="/{{ $key }}/index.html"><span class="cover"><small>{{ $book['mode'] === 'documentation' ? 'Documentation' : 'Learn' }}</small><b>{{ $book['title'] }}</b></span><div class="meter"><i></i></div><p>{{ $book['summary'] }}</p><p class="book-facts"><span data-book="{{ $book['slug'] }}" data-chapters="{{ $book['chapters'] }}">{{ $book['chapters'] }} chapters</span><span>{{ $book['place'] }}</span>@if ($book['isBroken'])<span class="badge changed">Something in it is not true</span>@endif</p></a></li>
@endforeach
</ul>
@endif
<p class="home-end"><button data-theme><svg class="icon icon-sun" aria-hidden="true"><use href="#i-sun"/></svg><svg class="icon icon-moon" aria-hidden="true"><use href="#i-moon"/></svg><span>Light or dark</span></button></p>
</main>
<script src="/assets/grid.js"></script>
<script src="/assets/app.js" defer></script>
</body>
</html>
