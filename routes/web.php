<?php

declare(strict_types=1);

use App\Library;
use Atendwa\Codebook\Http\ShowBook;
use Illuminate\Support\Facades\Route;

$assets = base_path('vendor/atendwa/codebook/assets');

Route::get('/', fn (Library $library) => view('shelf', ['books' => collect($library->books())->sortBy('title'), 'assets' => $assets]));

Route::get('/assets/{file}', fn (string $file) => response()->file("{$assets}/{$file}", [
    'Content-Type' => ['css' => 'text/css', 'js' => 'text/javascript', 'svg' => 'image/svg+xml', 'woff2' => 'font/woff2'][pathinfo($file, PATHINFO_EXTENSION)],
    'Cache-Control' => 'no-cache',
]))->where('file', '[a-z-]+\.(css|js|svg|woff2)');

Route::get('/{book}/{page?}', function (Library $library, string $book, string $page = '') {
    $found = $library->find($book) ?? abort(404);

    if ($page === '') {
        return redirect("/{$book}/index.html");
    }

    config([
        'codebook.path' => $found['folder'],
        'codebook.project_path' => $found['root'],
        'codebook.output' => $library->pages($book),
        'codebook.home' => '/',
    ]);

    return app(ShowBook::class)($page);
})->where('page', '.*');
