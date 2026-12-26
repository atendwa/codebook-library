<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\File;

abstract class TestCase extends BaseTestCase
{
    public string $projects;

    protected function setUp(): void
    {
        parent::setUp();

        $this->projects = sys_get_temp_dir() . '/library-' . uniqid();
        config(['library.projects' => $this->projects]);
        $this->app->useStoragePath("{$this->projects}-storage");

        $this->book('a/shop/.codebook', ['title' => 'Shop']);
        $this->book('b/shop/docs/codebook', ['title' => 'Other shop']);
        $this->book('a/shop/vendor/x/.codebook', ['title' => 'Not mine']);
        $this->book('a/shop/.claude/worktrees/x/.codebook', ['title' => 'Not mine']);
        File::ensureDirectoryExists("{$this->projects}/a/shop/src");
        File::put("{$this->projects}/a/shop/src/Order.php", "<?php\nclass Order {}\n");
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->projects);
        File::deleteDirectory("{$this->projects}-storage");

        parent::tearDown();
    }

    public function book(string $folder, array $settings): void
    {
        $parts = [['title' => 'One', 'chapters' => ['first']]];
        $defaults = ['slug' => 'shop', 'source' => ['src'], 'parts' => $parts];

        File::ensureDirectoryExists("{$this->projects}/{$folder}/chapters");
        File::put("{$this->projects}/{$folder}/book.json", json_encode([...$defaults, ...$settings]));
        File::put(
            "{$this->projects}/{$folder}/chapters/first.md",
            "---\ntitle: First chapter\nsummary: One.\n---\n\nText.\n",
        );
    }
}
