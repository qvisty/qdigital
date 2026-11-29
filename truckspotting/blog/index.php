<?php
declare(strict_types=1);
require __DIR__ . '/content.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === BLOG_PATH || $path === BLOG_PATH . 'index.php') {
    header('Location: ' . blog_url('da'), true, 301);
    exit;
}

$isSitemap = $path === BLOG_PATH . 'sitemap.xml';
$lang = '';
$slug = '';
if (!$isSitemap) {
    if (!is_string($path) || !str_starts_with($path, BLOG_PATH)
        || !preg_match('~^(da|en)(?:/([a-z0-9-]+))?/?$~D', substr($path, strlen(BLOG_PATH)), $route)
        || (isset($route[2]) && !blog_slug_valid($route[2]))) {
        http_response_code(404);
        exit('Page not found');
    }
    $lang = $route[1];
    $slug = $route[2] ?? '';
    if ($path !== blog_url($lang, $slug)) {
        header('Location: ' . blog_url($lang, $slug), true, 301);
        exit;
    }
}

header('Cache-Control: no-cache');
$articles = blog_read();

if ($isSitemap) {
    header('Content-Type: application/xml; charset=UTF-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
    foreach (BLOG_LANGUAGES as $locale => $label) {
        echo '<url><loc>', BLOG_ORIGIN, blog_url($locale), "</loc></url>\n";
        foreach ($articles as $key => $versions) {
            $published = $versions[$locale]['published'] ?? null;
            if ($published !== null) {
                echo '<url><loc>', BLOG_ORIGIN, blog_url($locale, (string) $key), '</loc><lastmod>',
                    $published['updated'], "</lastmod></url>\n";
            }
        }
    }
    echo "</urlset>\n";
    exit;
}

$article = $slug === '' ? null : blog_published($articles, $lang, $slug);
$danish = $lang === 'da';
if ($slug !== '' && $article === null) {
    http_response_code(404);
    exit($danish ? 'Artiklen findes ikke.' : 'Article not found.');
}
$other = $danish ? 'en' : 'da';
$hasAlternate = $slug === '' || blog_published($articles, $other, $slug) !== null;
$title = $article['title'] ?? 'Truckspotting';
$description = $article['description'] ?? ($danish
    ? 'Guides og historier om at spotte og samle lastbiler i Truckspotting.'
    : 'Guides and stories about spotting and collecting trucks in Truckspotting.');
?>
<!doctype html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= blog_escape($title) ?> | <?= $article ? 'Truckspotting' : 'Q Digital' ?></title>
  <meta name="description" content="<?= blog_escape($description) ?>">
  <link rel="canonical" href="<?= BLOG_ORIGIN . blog_url($lang, $slug) ?>">
  <?php if ($hasAlternate): ?>
    <?php foreach (BLOG_LANGUAGES as $locale => $label): ?>
      <link rel="alternate" hreflang="<?= $locale ?>" href="<?= BLOG_ORIGIN . blog_url($locale, $slug) ?>">
    <?php endforeach; ?>
  <?php endif; ?>
  <link rel="stylesheet" href="/style.css">
  <link rel="stylesheet" href="<?= BLOG_PATH ?>blog.css">
</head>
<body>
<main class="blog">
  <nav class="blog-nav">
    <a href="<?= $danish ? '/' : '/en/' ?>">Q Digital</a>
    <?php if ($article): ?><a href="<?= blog_url($lang) ?>"><?= $danish ? 'Alle artikler' : 'All articles' ?></a><?php endif; ?>
    <a href="<?= blog_url($other, $hasAlternate ? $slug : '') ?>" lang="<?= $other ?>"><?= BLOG_LANGUAGES[$other] ?></a>
  </nav>
  <h1><?= blog_escape($title) ?></h1>
  <?php if ($article): ?>
    <p class="blog-intro"><?= blog_escape($description) ?></p>
    <article>
      <?php foreach (blog_paragraphs($article['body']) as $paragraph): ?>
        <p><?= nl2br(blog_escape($paragraph), false) ?></p>
      <?php endforeach; ?>
    </article>
  <?php else: ?>
    <p class="blog-intro"><?= blog_escape($description) ?></p>
    <?php
      $listing = [];
      foreach ($articles as $key => $versions) {
          if (isset($versions[$lang]['published'])) {
              $listing[$key] = $versions[$lang]['published'];
          }
      }
      uasort($listing, fn ($a, $b) => strcmp($b['updated'], $a['updated']));
    ?>
    <?php if (!$listing): ?><p><?= $danish ? 'Der er endnu ingen artikler.' : 'No articles yet.' ?></p><?php endif; ?>
    <?php foreach ($listing as $key => $item): ?>
      <article>
        <h2><a href="<?= blog_url($lang, (string) $key) ?>"><?= blog_escape($item['title']) ?></a></h2>
        <p><?= blog_escape($item['description']) ?></p>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
  <p><a href="https://play.google.com/store/apps/details?id=dk.qdigital.truckspotting"><?= $danish ? 'Hent Truckspotting på Google Play' : 'Get Truckspotting on Google Play' ?></a></p>
</main>
</body>
</html>
