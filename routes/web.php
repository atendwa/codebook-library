<?php

declare(strict_types=1);

use App\Library;
use Atendwa\Codebook\Http\ShowBook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

$assets = base_path('vendor/atendwa/codebook/assets');

Route::get('/', function (Library $library) use ($assets): View {
    $books = collect($library->books())->sortBy('title');

    return view('shelf', [
        'hues' => $library->hues($books->all()),
        'assets' => $assets,
        'books' => $books,
    ]);
});

Route::get('/assets/{file}', function (string $file) use ($assets): BinaryFileResponse {
    $types = ['css' => 'text/css', 'js' => 'text/javascript', 'svg' => 'image/svg+xml', 'woff2' => 'font/woff2'];

    abort_if(! is_file("{$assets}/{$file}"), 404);

    return response()->file("{$assets}/{$file}", [
        'Content-Type' => $types[pathinfo($file, PATHINFO_EXTENSION)],
        'Cache-Control' => 'no-cache',
    ]);
})->where('file', '[a-z-]+\.(css|js|svg|woff2)');

Route::get('/{book}/{page?}', function (Library $library, string $book, string $page = ''): Response|RedirectResponse {
    $found = $library->find($book) ?? abort(404);

    if ($page === '') {
        return redirect("/{$book}/index.html");
    }

    config([
        'codebook.output' => $library->pages($book),
        'codebook.project_path' => $found['root'],
        'codebook.path' => $found['folder'],
        'codebook.home' => '/',
    ]);

    return app(ShowBook::class)($page);
})->where('page', '.*');
