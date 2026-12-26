<?php

declare(strict_types=1);

namespace App;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Finder\Finder;

/**
 * Finds the books of all projects. The project keeps its book, this app only reads it.
 */
class Library
{
    /** What a project can be, with the name of its tab. */
    public const TYPES = ['project' => 'Projects', 'package' => 'Packages', 'mobile' => 'Mobile apps'];

    /** Agents keep other checkouts of the same project in .claude, so each book would be there twice. */
    private const SKIP = ['.claude', 'vendor', 'node_modules', 'storage', 'tests'];

    /**
     * @return array<string, array{slug: string, title: string, summary: string, mode: string, type: string, tag: string, color: string, chapters: int, place: string, folder: string, root: string, isBroken: bool}>
     */
    public function books(): array
    {
        $projects = config()->string('library.projects');
        // Not Finder::exclude(), which would go through hidden folders such as .git.
        $files = Finder::create()->files()->in($projects)->depth('< 7')->name('book.json')->path('/codebook\/book\.json$/')
            ->ignoreDotFiles(false)->ignoreVCS(true)->ignoreUnreadableDirs()->exclude(self::SKIP)->sortByName();
        $books = [];

        foreach ($files as $file) {
            $folder = $file->getPath();
            $book = json_decode($file->getContents(), true);
            $book = is_array($book) ? $book : [];
            $project = preg_replace('#/(docs/)?\.?codebook$#', '', $folder);
            $slug = $key = $book['slug'] ?? Str::slug(basename($project));

            for ($number = 2; isset($books[$key]); $number++) {
                $key = "{$slug}-{$number}";
            }

            $mode = $book['mode'] ?? 'learn';
            $type = in_array($book['type'] ?? '', array_keys(self::TYPES), true) ? $book['type'] : '';
            $tag = Str::singular(self::TYPES[$type] ?? '');
            $books[$key] = [
                'slug' => $slug,
                'title' => $book['title'] ?? $slug,
                'summary' => $book['summary'] ?? '',
                'mode' => $mode,
                'type' => $type,
                'tag' => $tag !== '' && ($book['public'] ?? false) === true ? 'Public '.Str::lower($tag) : $tag,
                'color' => $book['color'] ?? ($mode === 'documentation' ? 'blue' : 'iris'),
                'chapters' => count(File::glob("{$folder}/chapters/*.md")),
                'place' => Str::after($project, "{$projects}/"),
                'folder' => $folder,
                'root' => isset($book['root']) ? (string) realpath(Str::startsWith($book['root'], '/') ? $book['root'] : "{$folder}/{$book['root']}") : $project,
                'isBroken' => is_file($this->pages($key).'/site/broken.html'),
            ];
        }

        // A page of a book needs its folder only, and a search for each picture would be a waste.
        Cache::forever('books', $books);

        return $books;
    }

    /**
     * @return array{folder: string, root: string}|null
     */
    public function find(string $key): ?array
    {
        $book = Cache::get('books')[$key] ?? null;

        return $book !== null && is_file("{$book['folder']}/book.json") ? $book : $this->books()[$key] ?? null;
    }

    public function pages(string $key): string
    {
        return storage_path("books/{$key}");
    }
}
