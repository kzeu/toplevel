<?php
declare(strict_types=1);
require __DIR__ . '/config/config.php';
require __DIR__ . '/config/store.php';
$base = rtrim(STORE_BASE_URL, '/');
$urls = [
    [$base . '/', 'weekly', '1.0'],
    [$base . '/solucoes.php', 'monthly', '0.8'],
    [$base . '/projetos.php', 'monthly', '0.7'],
    [$base . '/loja.php', 'weekly', '0.9'],
    [$base . '/sobre.php', 'monthly', '0.5'],
    [$base . '/contato.php', 'monthly', '0.5'],
];
try {
    $stmt = store_db()->query("SELECT slug FROM products WHERE is_published = 1 ORDER BY display_order ASC, name ASC");
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $slug) {
        $urls[] = [$base . '/produto.php?slug=' . rawurlencode((string)$slug), 'weekly', '0.9'];
    }
} catch (Throwable $e) {
    error_log('Sitemap Toplevel: ' . $e->getMessage());
}
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as [$loc, $freq, $priority]): ?>
  <url><loc><?= htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8') ?></loc><changefreq><?= $freq ?></changefreq><priority><?= $priority ?></priority></url>
<?php endforeach; ?>
</urlset>
