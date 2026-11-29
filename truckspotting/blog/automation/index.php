<?php
declare(strict_types=1);
require dirname(__DIR__) . '/content.php';

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
header('Content-Type: application/json; charset=UTF-8');

function automation_reply(int $status, array $body): never {
    http_response_code($status);
    echo json_encode($body, JSON_THROW_ON_ERROR);
    exit;
}

$configPath = dirname(blog_directory()) . '/config.php';
$config = is_file($configPath) ? require $configPath : [];
$token = $_SERVER['HTTP_X_BLOG_TOKEN'] ?? '';
$hash = $config['blog_token_hash'] ?? '';
if ($hash === '' || strlen($token) < 32 || !hash_equals($hash, hash('sha256', $token))) {
    automation_reply(401, ['error' => 'Unauthorized']);
}

date_default_timezone_set('Europe/Copenhagen');
$week = date('o-\WW');
$mode = ($config['blog_auto_publish'] ?? false) ? 'publish' : 'draft';
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') {
    $inventory = [];
    foreach (blog_read() as $slug => $versions) {
        $titles = [];
        $published = [];
        foreach ($versions as $lang => $entry) {
            $titles[$lang] = $entry['draft']['title'];
            if (isset($entry['published'])) {
                $published[$lang] = blog_url($lang, (string) $slug);
            }
        }
        $inventory[] = [
            'slug' => (string) $slug,
            'titles' => $titles,
            'published' => (object) $published,
            'generated_week' => $versions['da']['generated_week'] ?? null,
        ];
    }
    automation_reply(200, ['week' => $week, 'mode' => $mode, 'articles' => $inventory]);
}

if ($method !== 'POST') {
    header('Allow: GET, POST');
    automation_reply(405, ['error' => 'Method not allowed']);
}

$raw = file_get_contents('php://input', false, null, 0, 105001);
if ($raw === false || strlen($raw) > 105000) {
    automation_reply(413, ['error' => 'Payload too large']);
}
$request = json_decode($raw, true);
$slug = $request['slug'] ?? '';
$versions = $request['versions'] ?? null;
if (!is_string($slug) || !blog_slug_valid($slug) || !is_array($versions) || count($versions) !== 2) {
    automation_reply(400, ['error' => 'Invalid article']);
}
if (($request['week'] ?? '') !== $week || ($request['mode'] ?? '') !== $mode) {
    automation_reply(409, ['error' => 'Week or publishing mode changed']);
}

foreach (BLOG_LANGUAGES as $lang => $label) {
    $draft = $versions[$lang] ?? null;
    if (!is_array($draft) || !blog_draft_valid($draft)) {
        automation_reply(400, ['error' => 'Invalid language version']);
    }
    $versions[$lang] = array_intersect_key($draft, array_flip(['title', 'description', 'body']));
}

$saved = blog_update(function (array $articles) use ($slug, $versions, $mode, $week): ?array {
    if (isset($articles[$slug])) {
        return null;
    }
    foreach ($articles as $article) {
        if (($article['da']['generated_week'] ?? null) === $week) {
            return null;
        }
    }
    foreach ($versions as $lang => $draft) {
        $entry = ['draft' => $draft, 'revision' => bin2hex(random_bytes(16)), 'generated_week' => $week];
        if ($mode === 'publish') {
            $entry['published'] = $draft + ['updated' => date('Y-m-d')];
        }
        $articles[$slug][$lang] = $entry;
    }
    return $articles;
});
if (!$saved) {
    automation_reply(409, ['error' => 'Slug exists or weekly pair already generated']);
}
automation_reply(201, ['mode' => $mode, 'slug' => $slug]);
