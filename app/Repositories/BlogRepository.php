<?php

namespace App\Repositories;

use App\Models\Post;
use Illuminate\Support\Facades\File;

class BlogRepository
{
    private string $blogsPath;

    public function __construct(?string $blogsPath = null)
    {
        $this->blogsPath = $blogsPath ?? base_path('blogs');
    }

    public function all(): array
    {
        // Prefer DB posts if available
        $dbPosts = Post::query()->orderByDesc('created_at')->get();
        if ($dbPosts->isNotEmpty()) {
            return $dbPosts->map(function (Post $p) {
                return [
                    'slug' => $p->slug,
                    'title' => $p->title,
                    'author_name' => $p->author_name,
                    'excerpt' => $p->excerpt ?: $this->extractExcerpt($p->html),
                    'content' => $p->html,
                    'updated_at' => optional($p->updated_at)->getTimestamp() ?? time(),
                ];
            })->all();
        }

        $posts = [];
        if (!File::exists($this->blogsPath)) {
            return $posts;
        }

        $files = collect(File::files($this->blogsPath))
            ->filter(fn ($f) => strtolower($f->getExtension()) === 'html')
            ->sortByDesc(fn ($f) => $f->getMTime());

        foreach ($files as $file) {
            $posts[] = $this->mapFileToPost($file->getPathname());
        }

        return $posts;
    }

    public function latest(int $limit = 5): array
    {
        $dbPosts = Post::query()->orderByDesc('created_at')->limit($limit)->get();
        if ($dbPosts->isNotEmpty()) {
            return $dbPosts->map(function (Post $p) {
                return [
                    'slug' => $p->slug,
                    'title' => $p->title,
                    'author_name' => $p->author_name,
                    'excerpt' => $p->excerpt ?: $this->extractExcerpt($p->html),
                    'content' => $p->html,
                    'updated_at' => optional($p->updated_at)->getTimestamp() ?? time(),
                ];
            })->all();
        }

        return array_slice($this->all(), 0, $limit);
    }

    public function findBySlug(string $slug): ?array
    {
        // DB first
        $dbPost = Post::query()->where('slug', $slug)->first();
        if ($dbPost) {
            return [
                'slug' => $dbPost->slug,
                'title' => $dbPost->title,
                'author_name' => $dbPost->author_name,
                'excerpt' => $dbPost->excerpt ?: $this->extractExcerpt($dbPost->html),
                'content' => $dbPost->html,
                'updated_at' => optional($dbPost->updated_at)->getTimestamp() ?? time(),
            ];
        }

        $path = $this->blogsPath . DIRECTORY_SEPARATOR . $slug . '.html';
        if (!File::exists($path)) {
            return null;
        }

        return $this->mapFileToPost($path);
    }

    private function mapFileToPost(string $path): array
    {
        $filename = pathinfo($path, PATHINFO_FILENAME);
        $slug = $filename;
        $raw = File::get($path);
        [$detectedTitle, $bodyHtml] = $this->extractTitleAndBody($raw);
        $title = $detectedTitle ?: $this->humanizeTitle($filename);
        $content = $bodyHtml ?: $raw;
        $updatedAt = filemtime($path) ?: time();

        return [
            'slug' => $slug,
            'title' => $title,
            'excerpt' => $this->extractExcerpt($content),
            'content' => $content,
            'updated_at' => $updatedAt,
        ];
    }

    private function humanizeTitle(string $filename): string
    {
        $withSpaces = preg_replace('/[-_]+/', ' ', $filename);
        $withSpaces = trim($withSpaces ?? $filename);
        return ucwords($withSpaces);
    }

    private function extractExcerpt(string $html, int $limit = 200): string
    {
        $text = trim(strip_tags($html));
        if (mb_strlen($text) <= $limit) {
            return $text;
        }
        return rtrim(mb_substr($text, 0, $limit), " \t\n\r\0\x0B\xC2\xA0") . '…';
    }

    private function extractTitleAndBody(string $html): array
    {
        $title = '';
        $bodyHtml = '';
        // Quick check for <html> to avoid heavy parsing when not needed
        if (stripos($html, '<html') === false) {
            // Try to find first h1 as title if present
            if (preg_match('/<h1[^>]*>(.*?)<\\/h1>/is', $html, $m)) {
                $title = trim(strip_tags($m[1]));
            }
            $bodyHtml = $html;
            return [$title, $bodyHtml];
        }

        // Use DOMDocument for full HTML documents
        $internalErrors = libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $loaded = $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($internalErrors);

        if ($loaded) {
            $titleNodes = $dom->getElementsByTagName('title');
            if ($titleNodes->length > 0) {
                $title = trim($titleNodes->item(0)->textContent ?? '');
            }
            // Prefer first h1 inside body if present
            $body = $dom->getElementsByTagName('body')->item(0);
            if ($body) {
                $xpath = new \DOMXPath($dom);
                $h1 = $xpath->query('.//h1', $body)->item(0);
                if ($h1 && trim($h1->textContent) !== '') {
                    $title = trim($h1->textContent);
                }
                $bodyHtml = '';
                foreach ($body->childNodes as $child) {
                    $bodyHtml .= $dom->saveHTML($child);
                }
            } else {
                $bodyHtml = $html;
            }
        } else {
            $bodyHtml = $html;
        }

        return [$title, $bodyHtml];
    }
}


