<?php
declare(strict_types=1);
require __DIR__ . '/products.php';
require __DIR__ . '/content.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim((string) $path, '/'));
$product = $parts[1] ?? '';
$lang = $parts[2] ?? '';
$slug = $parts[3] ?? '';
$hub = $product === '' || $product === 'index.php' || $product === 'en';
$article = null;
$alternates = [];
$listing = [];
if ($hub) {
    $lang = $product === 'en' ? 'en' : 'da';
    $canonical = $lang === 'en' ? '/blog/en/' : '/blog/';
    $title = 'Q Digital Blog';
    $description = $lang === 'en' ? 'Guides, tips and features from our apps.' : 'Guides, tips og funktioner fra vores apps.';
    $alternates = ['da' => '/blog/', 'en' => '/blog/en/'];
} elseif (isset(BLOG_PRODUCTS[$product]) && count($parts) <= 4) {
    define('BLOG_PRODUCT', BLOG_PRODUCTS[$product]);
    define('BLOG_PATH', '/blog/' . $product . '/');
    define('BLOG_LANGUAGES', BLOG_PRODUCT['languages']);
    if ($lang === '') {
        header('Location: ' . blog_url(BLOG_PRODUCT['default']), true, 301);
        exit;
    }
    if ($slug === '' && in_array($lang, ['redaktion', 'automation'], true)) {
        if ($path !== BLOG_PATH . $lang . '/') {
            header('Location: ' . BLOG_PATH . $lang . '/', true, 308);
            exit;
        }
        require __DIR__ . '/' . $lang . '/index.php';
        exit;
    }

    if ($lang === 'sitemap.xml' && $slug === '') {
        header('Cache-Control: no-cache');
        header('Content-Type: application/xml; charset=UTF-8');
        $articles = blog_read();
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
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
    if (!isset(BLOG_LANGUAGES[$lang]) || ($slug !== '' && !blog_slug_valid($slug))) {
        http_response_code(404);
        exit('Page not found');
    }

    $articles = blog_read();
    $article = $slug === '' ? null : blog_published($articles, $lang, $slug);
    if ($slug !== '' && $article === null) {
        http_response_code(404);
        exit('Article not found');
    }
    $canonical = blog_url($lang, $slug);
    $title = $article['title'] ?? BLOG_PRODUCT['name'];
    $description = $article['description'] ?? BLOG_PRODUCT['descriptions'][$lang];
    foreach (BLOG_LANGUAGES as $locale => $label) {
        if ($slug === '' || blog_published($articles, $locale, $slug) !== null) {
            $alternates[$locale] = blog_url($locale, $slug);
        }
    }
    if ($article === null) {
        foreach ($articles as $key => $versions) {
            if (isset($versions[$lang]['published'])) {
                $listing[$key] = $versions[$lang]['published'];
            }
        }
        uasort($listing, fn ($a, $b) => strcmp($b['updated'], $a['updated']));
    }
} else {
    http_response_code(404);
    exit('Page not found');
}

if ($path !== $canonical) {
    header('Location: ' . $canonical, true, 301);
    exit;
}
header('Cache-Control: no-cache');
$languageLinks = $hub ? ['da' => 'Dansk', 'en' => 'English'] : array_intersect_key(BLOG_LANGUAGES, $alternates);
[$allArticles, $empty, $download] = BLOG_UI[$lang];
$hubUrl = $lang === 'da' ? '/blog/' : '/blog/en/';
?>
<!doctype html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= blog_escape($title) ?><?= $hub ? '' : ($article ? ' | ' . blog_escape(BLOG_PRODUCT['name']) : ' | Q Digital Blog') ?></title>
  <meta name="description" content="<?= blog_escape($description) ?>">
  <link rel="canonical" href="<?= BLOG_ORIGIN . $canonical ?>">
  <?php foreach ($alternates as $locale => $url): ?>
    <link rel="alternate" hreflang="<?= $locale ?>" href="<?= BLOG_ORIGIN . $url ?>">
  <?php endforeach; ?>
  <link rel="icon" href="/favicon.svg">
  <link rel="stylesheet" href="/style.css">
  <link rel="stylesheet" href="/blog/blog.css">
</head>
<body>
<header class="hero">
  <div class="wrap">
    <div class="top">
      <a class="brand" href="<?= $lang === 'da' ? '/' : '/en/' ?>"><span>Q</span> <b>Digital</b></a>
      <?php if (!$hub): ?><nav><a href="<?= $hubUrl ?>">Blog</a><a href="<?= blog_url($lang) ?>"><?= $allArticles ?></a></nav><?php endif; ?>
    </div>
    <div class="intro blog-hero">
      <h1><?= blog_escape($title) ?></h1>
      <p><?= blog_escape($description) ?></p>
    </div>
  </div>
</header>
<main class="wrap">
  <?php if (count($languageLinks) > 1): ?>
    <nav class="blog-nav">
      <?php foreach ($languageLinks as $locale => $label): ?>
        <?php if ($locale === $lang): ?>
          <b lang="<?= $locale ?>" aria-current="page"><?= $label ?></b>
        <?php else: ?>
          <a href="<?= $alternates[$locale] ?>" lang="<?= $locale ?>"><?= $label ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
  <?php endif; ?>
  <?php if ($hub): ?>
    <div class="projects blog-list">
      <?php foreach (BLOG_PRODUCTS as $id => $details): ?>
        <?php if (!isset($details['languages'][$lang])) { continue; } ?>
        <article class="product">
          <h2><a href="/blog/<?= $id ?>/<?= $lang ?>/"><?= blog_escape($details['name']) ?></a></h2>
          <p><?= blog_escape($details['descriptions'][$lang]) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  <?php elseif ($article): ?>
    <article class="blog-article">
      <?php foreach (blog_paragraphs($article['body']) as $paragraph): ?>
        <p><?= nl2br(blog_escape($paragraph), false) ?></p>
      <?php endforeach; ?>
    </article>
  <?php else: ?>
    <?php if (!$listing): ?><p><?= $empty ?></p><?php endif; ?>
    <div class="projects blog-list">
      <?php foreach ($listing as $key => $item): ?>
        <article class="product">
          <h2><a href="<?= blog_url($lang, (string) $key) ?>"><?= blog_escape($item['title']) ?></a></h2>
          <p><?= blog_escape($item['description']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if (!$hub): ?>
    <?php if (isset(BLOG_PRODUCT['play'])): ?>
      <p><a href="https://play.google.com/store/apps/details?id=<?= BLOG_PRODUCT['play'] ?>"><?= $download ?></a></p>
    <?php else: ?>
      <p><a href="<?= blog_escape(BLOG_PRODUCT['site']) ?>"><?= blog_escape(BLOG_PRODUCT['site_label'] ?? 'Besøg ' . BLOG_PRODUCT['name']) ?></a></p>
    <?php endif; ?>
  <?php endif; ?>
</main>
</body>
</html>
