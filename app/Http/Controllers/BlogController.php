<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    private function blogDirectory(): string
    {
        return resource_path('content/blog');
    }

    /**
     * List all blog posts sorted by date descending.
     */
    public function index(): View
    {
        $posts = $this->getAllPosts();

        return view('blog.index', compact('posts'));
    }

    /**
     * Render a single Markdown blog post safely by slug.
     */
    public function show(string $slug): View
    {
        $safeSlug = basename($slug);
        if ($safeSlug === '' || $safeSlug !== $slug || str_contains($safeSlug, '..')) {
            abort(404);
        }

        $path = $this->blogDirectory() . DIRECTORY_SEPARATOR . $safeSlug . '.md';
        if (! File::isFile($path)) {
            abort(404);
        }

        $parsed = $this->parseMarkdownFile($path, $safeSlug);

        $html = Str::markdown($parsed['body'], [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        $post = $parsed['meta'];
        $post['slug'] = $safeSlug;
        $post['url'] = route('blog.show', ['slug' => $safeSlug]);
        $post['html'] = $html;

        $relatedPosts = collect($this->getAllPosts())
            ->reject(fn (array $item) => $item['slug'] === $safeSlug)
            ->take(3)
            ->values()
            ->all();

        return view('blog.show', compact('post', 'relatedPosts'));
    }

    /**
     * Return all blog posts metadata sorted by date descending (reused by sitemap).
     *
     * @return list<array{slug: string, title: string, description: string, date: string, updated: string, category: string, url: string}>
     */
    public function getAllPosts(): array
    {
        $dir = $this->blogDirectory();
        if (! File::isDirectory($dir)) {
            return [];
        }

        $posts = [];
        foreach (File::files($dir) as $file) {
            if (strtolower($file->getExtension()) !== 'md') {
                continue;
            }

            $slug = $file->getFilenameWithoutExtension();
            $parsed = $this->parseMarkdownFile($file->getPathname(), $slug);
            $meta = $parsed['meta'];
            $meta['slug'] = $slug;
            $meta['url'] = route('blog.show', ['slug' => $slug]);
            $posts[] = $meta;
        }

        usort($posts, fn (array $a, array $b) => strcmp($b['date'], $a['date']));

        return $posts;
    }

    /**
     * Parse YAML-like frontmatter and body from a Markdown file without external packages.
     *
     * @return array{meta: array{title: string, description: string, date: string, updated: string, category: string}, body: string}
     */
    private function parseMarkdownFile(string $path, string $fallbackSlug): array
    {
        $raw = str_replace(["\r\n", "\r"], "\n", File::get($path));

        $fallbackDate = date('Y-m-d', File::lastModified($path));
        $meta = [
            'title' => $fallbackSlug,
            'description' => '',
            'date' => $fallbackDate,
            'updated' => $fallbackDate,
            'category' => 'ガイド',
        ];
        $body = $raw;

        if (preg_match('/\A---\n(.*?)\n---\n?(.*)\z/s', $raw, $matches)) {
            foreach (explode("\n", $matches[1]) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }
                $parts = explode(':', $line, 2);
                if (count($parts) !== 2) {
                    continue;
                }
                $key = strtolower(trim($parts[0]));
                $value = trim($parts[1]);
                if (
                    (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                    (str_starts_with($value, "'") && str_ends_with($value, "'"))
                ) {
                    $value = substr($value, 1, -1);
                }
                if (array_key_exists($key, $meta)) {
                    $meta[$key] = $value;
                }
            }
            $body = ltrim($matches[2], "\n");
        }

        if ($meta['updated'] === '') {
            $meta['updated'] = $meta['date'];
        }

        return [
            'meta' => $meta,
            'body' => $body,
        ];
    }
}
