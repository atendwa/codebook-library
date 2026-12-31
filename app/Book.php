<?php

declare(strict_types=1);

namespace App;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * @phpstan-type Card array{slug: string, title: string, summary: string, mode: string, type: string, tag: string, family: string, chapters: list<string>, place: string, folder: string, root: string}
 */
final readonly class Book
{
    private const array ECOSYSTEMS = ['laravel', 'filament', 'nativephp'];

    /** @var array<array-key, mixed> */
    private array $settings;

    private string $project;

    public function __construct(private string $folder)
    {
        $this->settings = Arr::wrap(json_decode(File::get("{$folder}/book.json"), associative: true));
        $this->project = (string) preg_replace('#/(docs/)?\.?codebook$#', '', $folder);
    }

    public function slug(): string
    {
        return $this->text('slug', Str::slug(basename($this->project)));
    }

    /**
     * @return Card
     */
    public function card(string $projects): array
    {
        $mode = $this->text('mode', 'learn');
        $type = $this->type();

        return [
            'chapters' => array_map(fn (string $file): string => basename($file, '.md'), glob("{$this->folder}/chapters/*.md") ?: []),
            'place' => Str::after($this->project, "{$projects}/"),
            'title' => $this->text('title', $this->slug()),
            'summary' => $this->text('summary', ''),
            'folder' => $this->folder,
            'family' => $this->family($projects),
            'tag' => $this->tag($type),
            'slug' => $this->slug(),
            'root' => $this->root(),
            'mode' => $mode,
            'type' => $type,
        ];
    }

    /**
     * Projects belong together when they share a folder of their own, or the first word of their name.
     */
    private function family(string $projects): string
    {
        $folders = explode('/', Str::after($this->project, "{$projects}/"));
        $name = count($folders) > 2 ? $folders[1] : end($folders);
        $words = array_diff(explode('-', Str::slug($name, dictionary: ['_' => '-'])), self::ECOSYSTEMS);

        return (string) (Arr::first($words) ?? $name);
    }

    private function type(): string
    {
        $type = $this->text('type', '');

        return array_key_exists($type, Library::TYPES) ? $type : '';
    }

    private function tag(string $type): string
    {
        $tag = Str::singular(Library::TYPES[$type] ?? '');

        return filled($tag) && ($this->settings['public'] ?? false) === true ? 'Public ' . Str::lower($tag) : $tag;
    }

    private function root(): string
    {
        $root = $this->text('root', '');

        return match (true) {
            $root === '' => $this->project,
            str_starts_with($root, '/') => (string) realpath($root),
            default => (string) realpath("{$this->folder}/{$root}"),
        };
    }

    private function text(string $key, string $default): string
    {
        $value = $this->settings[$key] ?? null;

        return is_string($value) ? $value : $default;
    }
}
