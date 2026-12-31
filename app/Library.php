<?php

declare(strict_types=1);

namespace App;

use Illuminate\Support\Facades\Cache;
use Symfony\Component\Finder\Finder;

/**
 * @phpstan-import-type Card from Book
 */
class Library
{
    public const array TYPES = ['project' => 'Projects', 'package' => 'Packages', 'mobile' => 'Mobile apps'];

    private const array SKIP = ['.claude', 'vendor', 'node_modules', 'storage', 'tests'];

    /**
     * @return array<string, Card>
     */
    public function books(): array
    {
        $projects = config()->string('library.projects');
        $books = [];

        foreach ($this->files($projects) as $file) {
            $book = new Book($file->getPath());
            $books[$this->key($book->slug(), $books)] = $book->card($projects);
        }

        Cache::forever('books', $books);

        return $books;
    }

    /**
     * A hue for each family, a golden angle apart, so that neighbours in the list never look alike.
     *
     * @param  array<string, Card>  $books
     *
     * @return array<string, int>
     */
    public function hues(array $books): array
    {
        $families = array_values(array_unique(array_column($books, 'family')));

        return array_combine($families, array_map(fn (int $place): int => (int) round(256 + $place * 137.508) % 360, array_keys($families)));
    }

    /**
     * @return Card|null
     */
    public function find(string $key): ?array
    {
        /** @var array<string, Card> $known */
        $known = Cache::get('books', []);
        $book = $known[$key] ?? null;

        return is_array($book) && is_file("{$book['folder']}/book.json") ? $book : $this->books()[$key] ?? null;
    }

    public function pages(string $key): string
    {
        return storage_path("books/{$key}");
    }

    public function isBroken(string $key): bool
    {
        return is_file($this->pages($key) . '/site/broken.html');
    }

    private function files(string $projects): Finder
    {
        return Finder::create()
            ->files()
            ->in($projects)
            ->depth('< 7')
            ->name('book.json')
            ->path('/codebook\/book\.json$/')
            ->ignoreDotFiles(false)
            ->ignoreVCS(true)
            ->ignoreUnreadableDirs()
            ->exclude(self::SKIP)
            ->sortByName();
    }

    /**
     * @param  array<string, Card>  $taken
     */
    private function key(string $slug, array $taken): string
    {
        $key = $slug;

        for ($number = 2; isset($taken[$key]); ++$number) {
            $key = "{$slug}-{$number}";
        }

        return $key;
    }
}
