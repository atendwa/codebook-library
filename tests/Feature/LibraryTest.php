<?php

declare(strict_types=1);

use App\Library;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

it('gathers the books and leaves out the ones that are not yours', function (): void {
    $this->get('/')->assertOk()
        ->assertSeeInOrder(['Other shop', 'b/shop', 'Shop', 'a/shop'])
        ->assertSee('/shop-2/index.html')
        ->assertDontSee('Not mine');
});

it('shows a book with a link back and one to the editor', function (): void {
    $this->get('/shop')->assertRedirect('/shop/index.html');
    $this->get('/shop/first.html')->assertOk()
        ->assertSee('First chapter')
        ->assertSee('<a class="all-books" href="/">', false)
        ->assertSee("file={$this->projects}/a/shop/{file}", false);
});

it('sends the assets of Codebook and nothing else', function (): void {
    $this->get('/assets/style.css')->assertOk();
    $this->get('/assets/nothing.css')->assertNotFound();
    $this->get('/nothing/index.html')->assertNotFound();
    $this->get('/shop/..%2f..%2f..%2fcomposer.json')->assertNotFound();
});

it('answers only to this computer', function (string $host, int $status): void {
    $this->get("http://{$host}/")->assertStatus($status);
})->with([
    'its name' => ['localhost', 200],
    'its address' => ['127.0.0.1', 200],
    'another name' => ['elsewhere.test', 403],
    'another name that starts the same' => ['localhost.elsewhere.test', 403],
]);

it('has a tab and a tag for each type of book', function (): void {
    $this->get('/')->assertDontSee('class="tag"', false)->assertDontSee('value="package"', false);

    $this->book('a/shop/.codebook', ['type' => 'package', 'public' => true]);
    $this->book('b/shop/docs/codebook', ['type' => 'mobile']);

    $this->get('/')->assertOk()
        ->assertSee('Packages 1')
        ->assertSee('Mobile apps 1')
        ->assertDontSee('Projects 0')
        ->assertSee('<span class="tag">Public package</span>', false)
        ->assertSee('<span class="tag">Mobile app</span>', false);
});

it('survives a book.json that makes no sense', function (string $content): void {
    File::put("{$this->projects}/b/shop/docs/codebook/book.json", $content);

    $this->get('/')->assertOk()->assertSee('b/shop');
})->with([
    'wrong kinds of value' => ['{"title": ["a"], "type": ["nonsense"], "color": 5}'],
    'not JSON' => ['not json'],
    'JSON, but text' => ['"text"'],
    'empty' => [''],
]);

it('shows markup in the title and summary of a book as text', function (): void {
    $this->book('a/shop/.codebook', ['title' => '<script>alert(1)</script>', 'summary' => '<img src=x onerror=alert(2)>']);

    $this->get('/')->assertOk()
        ->assertSee(['<script>alert(1)</script>', '<img src=x onerror=alert(2)>'])
        ->assertDontSee(['<script>alert(1)', '<img src=x'], escape: false);
});

it('says so when a book is not true any more', function (): void {
    $this->get('/')->assertDontSee('Something in it is not true');

    File::put("{$this->projects}/a/shop/.codebook/chapters/first.md", "---\ntitle: First\nsummary: One.\n---\n\n[Gone](src/Gone.php#Gone)\n");
    $this->get('/shop/index.html')->assertOk();

    $this->get('/')->assertSee('Something in it is not true');
});

it('finds a new book without a visit to the shelf', function (): void {
    Cache::forever('books', []);

    $this->get('/shop/index.html')->assertOk();
});

it('starts the names of files where the book says', function (string $root, string $expected): void {
    $this->book('a/shop/.codebook', ['root' => str_replace('{projects}', $this->projects, $root)]);

    expect(app(Library::class)->books()['shop']['root'])->toBe($this->projects . $expected);
})->with([
    'from the book' => ['../..', '/a'],
    'a full path' => ['{projects}/b', '/b'],
    'nothing' => ['', '/a/shop'],
]);

it('names the chapters of a book, so that it can be marked as read', function (): void {
    $this->get('/')->assertOk()
        ->assertSee('data-mark="shop" data-title="Shop" data-slugs="first"', false)
        ->assertSee('value="unread"', false);
});

it('gives related books one cover colour, and others another', function (array $places, array $families): void {
    File::cleanDirectory($this->projects);

    foreach ($places as $place) {
        $this->book("{$place}/.codebook", ['title' => $place]);
    }

    $library = app(Library::class);
    $books = $library->books();

    expect(array_values(array_unique(array_column($books, 'family'))))->toEqualCanonicalizing($families)
        ->and(array_unique($library->hues($books)))->toHaveCount(count($families));
})->with([
    'a folder of their own' => [['work/Cafe/cafe-app', 'work/Cafe/till', 'work/legal'], ['cafe', 'legal']],
    'the first word of the name' => [['packages/erp-setup', 'packages/erp-su', 'packages/laravel-erp-tools'], ['erp']],
    'only a framework in common' => [['packages/filament-feedback', 'packages/filament-page-guide', 'packages/laravel'], ['feedback', 'page', 'laravel']],
]);

it('puts the colour of a book on its cover only', function (): void {
    $this->book('a/shop/.codebook', ['color' => 'rose']);

    $this->get('/')->assertSee('data-color="own" style="--h: 256; --c: .13"', false);
});

it('says when there are no books', function (): void {
    File::cleanDirectory($this->projects);

    $this->get('/')->assertOk()->assertSee('No books in');
});
