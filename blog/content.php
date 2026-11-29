<?php
declare(strict_types=1);

const BLOG_ORIGIN = 'https://qdigital.dk';

function blog_escape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function blog_paragraphs(string $body): array {
    return preg_split('/\R[ \t]*\R/u', $body) ?: [];
}

function blog_directory(): string {
    return (getenv('TRUCKSPOTTING_DATA') ?: dirname(__DIR__, 2) . '/truckspotting-data') . '/' . BLOG_PRODUCT['data'];
}

function blog_read(): array {
    $file = blog_directory() . '/articles.json';
    if (!is_file($file)) {
        return [];
    }
    $contents = file_get_contents($file);
    if ($contents === false) {
        throw new RuntimeException('Could not read articles.');
    }
    return json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
}

function blog_slug_valid(string $slug): bool {
    return strlen($slug) <= 80 && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug) === 1;
}

function blog_url(string $lang, string $slug = ''): string {
    return BLOG_PATH . $lang . '/' . ($slug === '' ? '' : $slug . '/');
}

function blog_published(array $articles, string $lang, string $slug): ?array {
    return $articles[$slug][$lang]['published'] ?? null;
}

function blog_draft_valid(array $draft): bool {
    foreach (['title' => 240, 'description' => 640, 'body' => 50000] as $field => $max) {
        $value = $draft[$field] ?? null;
        if (!is_string($value) || trim($value) === '' || strlen($value) > $max || !preg_match('//u', $value)) {
            return false;
        }
    }
    return true;
}

/** Apply a change under the same lock for editors and scheduled writers. */
function blog_update(callable $change): bool {
    $dir = blog_directory();
    $lock = fopen($dir . '/articles.lock', 'c');
    if ($lock === false) {
        throw new RuntimeException('Could not open article lock.');
    }

    $temporary = false;
    try {
        if (!flock($lock, LOCK_EX)) {
            throw new RuntimeException('Could not lock articles.');
        }
        $articles = $change(blog_read());
        if ($articles === null) {
            return false;
        }
        $encoded = json_encode($articles, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $temporary = tempnam($dir, 'articles-');
        if ($temporary === false || file_put_contents($temporary, $encoded) !== strlen($encoded)
            || !rename($temporary, $dir . '/articles.json')) {
            throw new RuntimeException('Could not save articles.');
        }
        $temporary = false;
        return true;
    } finally {
        if ($temporary !== false && is_file($temporary)) {
            unlink($temporary);
        }
        fclose($lock);
    }
}

function blog_save(string $lang, string $slug, array $draft, string $action, string $revision): bool {
    return blog_update(function (array $articles) use ($lang, $slug, $draft, $action, $revision): ?array {
        $entry = $articles[$slug][$lang] ?? [];
        if (($entry['revision'] ?? '') !== $revision
            || ($action === 'unpublish' && !isset($entry['published']))
            || ($action === 'reject' && (!isset($entry['draft']) || isset($entry['published'])))) {
            return null;
        }
        $entry['revision'] = bin2hex(random_bytes(16));
        if ($action === 'unpublish') {
            unset($entry['published']);
            $entry['published_once'] = true;
        } elseif ($action === 'reject') {
            $entry['rejected'] = true;
        } else {
            unset($entry['rejected']);
            $entry['draft'] = $draft;
            if ($action === 'publish') {
                $entry['published'] = $draft + ['updated' => gmdate('Y-m-d')];
                $entry['published_once'] = true;
            }
        }
        $articles[$slug][$lang] = $entry;
        return $articles;
    });
}
