<?php
$css = file_get_contents(__DIR__ . '/../assets/css/style.css');
$js = file_get_contents(__DIR__ . '/../assets/js/script.js');
foreach (['.nav-toggle', '.site-nav[hidden]', '.qris-modal-card h2{color:var(--forest)', 'z-index:1000'] as $expected) {
    if (!str_contains($css, $expected)) throw new RuntimeException('Responsive CSS is missing ' . $expected);
}
foreach (['nav.hidden ? open() : close()', "event.target.closest('a')", "event.key === 'Escape'", '!header.contains(event.target)'] as $expected) {
    if (!str_contains($js, $expected)) throw new RuntimeException('Navigation behavior is missing ' . $expected);
}
echo "Responsive navigation and QRIS contrast tests passed\n";
