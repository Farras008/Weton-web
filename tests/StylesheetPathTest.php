<?php
$css = __DIR__ . '/../assets/css/style.css';
if (!is_file($css) || filesize($css) < 1000) throw new RuntimeException('Main stylesheet is missing or unexpectedly small.');
foreach (['index.php', 'tentang.php', 'kebijakan-privasi.php', 'kontak.php'] as $file) {
    $source = file_get_contents(__DIR__ . '/../' . $file);
    if (!str_contains($source, 'href="/assets/css/style.css')) throw new RuntimeException($file . ' does not use a root-relative stylesheet path.');
}
$article = file_get_contents(__DIR__ . '/../artikel.php');
if (!str_contains($article, '$assetBase = \'/assets\';')) throw new RuntimeException('Article pages do not use the root assets directory.');
echo "Stylesheet path tests passed\n";
