<?php
$root = dirname(__DIR__);
$create = file_get_contents($root . '/payment/kasera-create.php');
if (!str_contains($create, "\$csrf===''") || str_contains($create, "hash_equals(\$_SESSION['payment_csrf']??''")) throw new RuntimeException('Token CSRF kosong harus ditolak.');
$htaccess = file_get_contents($root . '/.htaccess');
foreach (['config', 'data', 'database', 'lib', 'templates', 'tests', 'tools'] as $dir) {
    if (!preg_match('/^RewriteRule \^\([a-z|]*\b' . $dir . '\b[a-z|]*\).*\[F/m', $htaccess)) throw new RuntimeException('Folder internal belum diblokir: ' . $dir);
}
// index.php juga ditampilkan dari /payment/, jadi link internal harus diawali garis miring.
if (preg_match('/href="[a-z-]+\.php/', file_get_contents($root . '/index.php'), $m)) throw new RuntimeException('Link relatif di index.php: ' . $m[0]);
echo "Security boundary tests passed\n";
