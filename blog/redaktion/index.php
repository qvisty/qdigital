<?php
declare(strict_types=1);
if (!defined('BLOG_PRODUCT')) {
    http_response_code(404);
    exit;
}

const EDITOR_PATH = BLOG_PATH . 'redaktion/';

function editor_field(array $source, string $key): string {
    return is_string($source[$key] ?? null) ? trim($source[$key]) : '';
}

function editor_url(string $slug, string $lang): string {
    return EDITOR_PATH . '?' . http_build_query(['slug' => $slug, 'lang' => $lang]);
}

function editor_redirect(string $location = EDITOR_PATH): never {
    header('Location: ' . $location, true, 303);
    exit;
}

// Serialize password checks per client so simultaneous requests cannot bypass the delay.
function editor_login(string $password, string $hash): bool {
    $bucket = substr(hash('sha256', $_SERVER['REMOTE_ADDR'] ?? ''), 0, 2);
    $file = fopen(blog_directory() . '/login-' . $bucket, 'c+');
    if ($file === false) {
        return false;
    }
    try {
        if (!flock($file, LOCK_EX) || (int) stream_get_contents($file) > time()) {
            return false;
        }
        if (strlen($password) <= 72 && password_verify($password, $hash)) {
            return true;
        }
        rewind($file);
        fwrite($file, (string) (time() + 15));
        ftruncate($file, ftell($file));
        return false;
    } finally {
        fclose($file);
    }
}

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
$directory = blog_directory();
$configFile = dirname($directory) . '/config.php';
$config = is_file($configFile) ? require $configFile : [];
$hash = $config['admin_hash'] ?? '';
if ($hash === '' || !is_dir($directory) || !is_writable($directory)) {
    http_response_code(503);
    exit('Blogredaktionen kræver en skrivbar blogmappe og Truckspottings redaktøradgang.');
}

session_name('tsblog');
session_start([
    'use_strict_mode' => true,
    'cookie_path' => EDITOR_PATH,
    'cookie_secure' => !in_array(PHP_SAPI, ['cli', 'cli-server'], true),
    'cookie_httponly' => true,
    'cookie_samesite' => 'Strict',
]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$csrf = blog_escape($_SESSION['csrf']);
$loggedIn = hash_equals((string) ($_SESSION['editor'] ?? ''), hash('sha256', $hash));
$message = '';
$lang = editor_field($_GET, 'lang');
$lang = isset(BLOG_LANGUAGES[$lang]) ? $lang : 'da';
$slug = editor_field($_GET, 'slug');
$slug = blog_slug_valid($slug) ? $slug : '';
$submitted = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], editor_field($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Genindlæs siden, og prøv igen.');
    }
    $action = editor_field($_POST, 'action');
    $password = $_POST['password'] ?? '';
    if ($action === 'login' && is_string($password) && editor_login($password, $hash)) {
        session_regenerate_id(true);
        $_SESSION = ['editor' => hash('sha256', $hash)];
        editor_redirect();
    }
    if (!$loggedIn) {
        $message = 'Login mislykkedes. Vent 15 sekunder, før du prøver igen.';
    } elseif ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        editor_redirect();
    } elseif (in_array($action, ['draft', 'publish', 'unpublish', 'reject', 'preview'], true)) {
        $slug = editor_field($_POST, 'slug');
        $lang = editor_field($_POST, 'lang');
        $revision = editor_field($_POST, 'revision');
        $submitted = [
            'title' => editor_field($_POST, 'title'),
            'description' => editor_field($_POST, 'description'),
            'body' => editor_field($_POST, 'body'),
        ];
        if (!blog_slug_valid($slug) || !isset(BLOG_LANGUAGES[$lang])) {
            $message = 'Vælg sprog og brug små bogstaver, tal og bindestreger i URL-navnet.';
        } elseif (in_array($action, ['draft', 'publish', 'preview'], true) && !blog_draft_valid($submitted)) {
            $message = 'Udfyld titel, beskrivelse og tekst inden for feltgrænserne.';
        } elseif ($action === 'preview') {
            $preview = $submitted;
        } elseif (blog_save($lang, $slug, $submitted, $action, $revision)) {
            $_SESSION['notice'] = ['draft' => 'Kladden er gemt.', 'publish' => 'Artiklen er udgivet.',
                'unpublish' => 'Artiklen er trukket tilbage.', 'reject' => 'Kladden er afvist.'][$action];
            editor_redirect(editor_url($slug, $lang));
        } else {
            $message = 'Artiklen er ændret siden du åbnede den. Kopiér dine ændringer, og åbn artiklen igen.';
        }
    }
}

$articles = $loggedIn ? blog_read() : [];
$entry = $articles[$slug][$lang] ?? [];
$draft = $submitted ?? $entry['draft'] ?? ['title' => '', 'description' => '', 'body' => ''];
$revision = $submitted !== null ? editor_field($_POST, 'revision') : ($entry['revision'] ?? '');
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);
?>
<!doctype html>
<html lang="da">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= blog_escape(BLOG_PRODUCT['name']) ?> · Redaktion</title>
  <link rel="stylesheet" href="/style.css">
  <link rel="stylesheet" href="/blog/blog.css">
</head>
<body>
<main class="blog">
  <nav class="blog-nav">
    <a href="/blog/">Q Digital Blog</a>
    <?php foreach (BLOG_LANGUAGES as $locale => $label): ?>
      <a href="<?= blog_url($locale) ?>" lang="<?= $locale ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </nav>
  <h1><?= blog_escape(BLOG_PRODUCT['name']) ?> · Redaktion</h1>
  <?php if ($message !== ''): ?><p role="alert"><?= blog_escape($message) ?></p><?php endif; ?>
  <?php if ($notice !== ''): ?><p role="status"><?= blog_escape($notice) ?></p><?php endif; ?>
  <?php if (!$loggedIn): ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= $csrf ?>">
      <label>Adgangskode <input name="password" type="password" autocomplete="current-password" required></label>
      <div><button name="action" value="login">Log ind</button></div>
    </form>
  <?php else: ?>
    <form method="post" action="<?= EDITOR_PATH ?>">
      <input type="hidden" name="csrf" value="<?= $csrf ?>">
      <div><button name="action" value="logout">Log ud</button></div>
    </form>
    <h2>Artikler</h2>
    <p><a href="<?= EDITOR_PATH ?>">Ny artikel</a></p>
    <ul>
      <?php foreach ($articles as $key => $versions): ?>
        <li><?= blog_escape((string) $key) ?>
          <?php foreach (BLOG_LANGUAGES as $locale => $label): ?>
            <a href="<?= blog_escape(editor_url((string) $key, $locale)) ?>"><?= $label ?></a>
            (<?= isset($versions[$locale]['published']) ? 'udgivet' : (isset($versions[$locale]['rejected']) ? 'afvist' : (isset($versions[$locale]['draft']) ? 'kladde' : 'ny')) ?>)
          <?php endforeach; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <h2><?= $revision === '' ? 'Ny artikel eller sprogversion' : 'Rediger artikel' ?></h2>
    <?php if (isset($entry['published'])): ?><p><a href="<?= blog_url($lang, $slug) ?>">Åbn den udgivne artikel</a></p><?php endif; ?>
    <?php if (isset($preview)): ?>
      <article lang="<?= $lang ?>">
        <h3><?= blog_escape($preview['title']) ?></h3>
        <p><?= blog_escape($preview['description']) ?></p>
        <?php foreach (blog_paragraphs($preview['body']) as $paragraph): ?>
          <p><?= nl2br(blog_escape($paragraph), false) ?></p>
        <?php endforeach; ?>
      </article>
    <?php endif; ?>
    <form method="post" action="<?= EDITOR_PATH ?>">
      <input type="hidden" name="csrf" value="<?= $csrf ?>">
      <input type="hidden" name="revision" value="<?= blog_escape($revision) ?>">
      <label>URL-navn (brug samme navn til begge sprog)
        <input name="slug" required maxlength="80" pattern="[a-z0-9]+(-[a-z0-9]+)*"
          value="<?= blog_escape($slug) ?>" <?= $revision !== '' ? 'readonly' : '' ?>>
      </label>
      <label>Sprog
        <?php if ($revision !== '' && isset(BLOG_LANGUAGES[$lang])): ?>
          <input type="hidden" name="lang" value="<?= $lang ?>">
          <span><?= BLOG_LANGUAGES[$lang] ?></span>
        <?php else: ?>
          <select name="lang">
            <?php foreach (BLOG_LANGUAGES as $locale => $label): ?>
              <option value="<?= $locale ?>" <?= $locale === $lang ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
      </label>
      <label>Titel <input name="title" maxlength="120" required value="<?= blog_escape($draft['title']) ?>"></label>
      <label>Beskrivelse <input name="description" maxlength="160" required value="<?= blog_escape($draft['description']) ?>"></label>
      <label>Artikeltekst <textarea name="body" rows="16" maxlength="25000" required><?= "\n" . blog_escape($draft['body']) ?></textarea></label>
      <div class="blog-actions">
        <button name="action" value="preview">Forhåndsvis</button>
        <button name="action" value="draft">Gem kladde</button>
        <button name="action" value="publish">Udgiv</button>
        <?php if (isset($entry['published'])): ?>
          <button name="action" value="unpublish" formnovalidate>Træk tilbage</button>
        <?php elseif (isset($entry['draft']) && !isset($entry['rejected'])): ?>
          <button name="action" value="reject" formnovalidate>Afvis kladde</button>
        <?php endif; ?>
      </div>
    </form>
  <?php endif; ?>
</main>
</body>
</html>
