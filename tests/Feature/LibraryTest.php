<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class LibraryTest extends TestCase
{
    private string $projects;

    protected function setUp(): void
    {
        parent::setUp();
        $this->projects = sys_get_temp_dir().'/library-'.uniqid();
        config(['library.projects' => $this->projects]);
        $this->app->useStoragePath("{$this->projects}-storage");

        foreach (['a/shop/.codebook' => 'Shop', 'b/shop/docs/codebook' => 'Other shop', 'a/shop/vendor/x/.codebook' => 'Not mine', 'a/shop/.claude/worktrees/x/.codebook' => 'Not mine'] as $folder => $title) {
            File::ensureDirectoryExists("{$this->projects}/{$folder}/chapters");
            File::put("{$this->projects}/{$folder}/book.json", json_encode(['title' => $title, 'slug' => 'shop', 'source' => ['src'], 'parts' => [['title' => 'One', 'chapters' => ['first']]]]));
            File::put("{$this->projects}/{$folder}/chapters/first.md", "---\ntitle: First chapter\nsummary: One.\n---\n\nText.\n");
        }
        File::ensureDirectoryExists("{$this->projects}/a/shop/src");
        File::put("{$this->projects}/a/shop/src/Order.php", "<?php\nclass Order {}\n");
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->projects);
        File::deleteDirectory("{$this->projects}-storage");
        parent::tearDown();
    }

    public function test_it_gathers_books_and_shows_one(): void
    {
        $this->get('/')->assertOk()->assertSeeInOrder(['Other shop', 'b/shop', 'Shop', 'a/shop'])->assertSee('/shop-2/index.html')->assertDontSee('Not mine');
        $this->get('/shop')->assertRedirect('/shop/index.html');
        $this->get('/shop/first.html')->assertOk()->assertSee('First chapter')->assertSee('<a class="all-books" href="/">', false)->assertSee("file={$this->projects}/a/shop/{file}", false);
        $this->get('/assets/style.css')->assertOk();
        $this->get('/nothing/index.html')->assertNotFound();
        $this->get('/shop/..%2f..%2f..%2fcomposer.json')->assertNotFound();
        $this->get('http://elsewhere.test/')->assertForbidden();
    }

    public function test_books_have_a_tab_and_a_tag_for_their_type(): void
    {
        $this->get('/')->assertDontSee('class="tag"', false)->assertDontSee('value="package"', false);

        foreach (['a/shop/.codebook' => ['type' => 'package', 'public' => true], 'b/shop/docs/codebook' => ['type' => 'mobile']] as $folder => $fields) {
            $file = "{$this->projects}/{$folder}/book.json";
            File::put($file, json_encode([...json_decode(File::get($file), true), ...$fields]));
        }

        $this->get('/')->assertOk()->assertSee('Packages 1')->assertSee('Mobile apps 1')->assertDontSee('Projects 0')
            ->assertSee('<span class="tag">Public package</span>', false)->assertSee('<span class="tag">Mobile app</span>', false);

        File::put($file, json_encode(['title' => 'Odd', 'type' => ['nonsense']]));
        $this->get('/')->assertOk()->assertSee('Odd');
    }

    public function test_a_new_book_is_found_without_visiting_the_shelf(): void
    {
        Cache::forever('books', []);
        $this->get('/shop/index.html')->assertOk();
    }
}
