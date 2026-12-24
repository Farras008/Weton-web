<?php
/** Daftar artikel dalam satu tema ($tema). */
require __DIR__ . '/alat-artikel.php';
[$nama, $ringkas] = ArticleData::TEMA[$tema];
[$pembuka, $judulLanjut, $lanjut] = ArtikelTopik::DATA[$tema];
$daftar = ArticleData::tema($tema);
// Kartu pertama selebar halaman; sisa baris tiga kolom dibagi dua supaya tidak ada tempat kosong.
$susunan = $tema === 'penanggalan' ? 'ar-bulanan' : (count($daftar) > 20 ? 'ar-rapat' : 'ar-sorot ar-sisa-' . (count($daftar) - 1) % 3);
$urutWuku = 0;
?>
<div class="ar ar-<?= $tema ?>">
    <?php $muka([['Artikel', ArticleData::listingPath()]], 'Primbon dan budaya Jawa', $nama, $e($ringkas) . '.', count($daftar) . ' artikel', $lingkar($ikonTopik($tema))); ?>
    <div class="ar-lembar">
        <section class="ar-bagian ar-cerita"><?php foreach ($pembuka as $blok) echo ArticleData::render($blok); ?></section>
        <section class="ar-bagian" aria-labelledby="semua-title"><h2 id="semua-title">Semua artikel <?= $e($nama) ?></h2>
        <div class="ar-berita-daftar <?= $susunan ?>"><?php foreach ($daftar as $itemSlug => $item): ?><article class="ar-berita"><div class="ar-berita-gambar" aria-hidden="true"><?= str_starts_with($itemSlug, 'wuku-') ? '<b class="ar-angka">' . ++$urutWuku . '</b>' : $gambarArtikel($itemSlug, $tema) ?></div><div class="ar-berita-isi"><h3><a href="<?= ArticleData::path($itemSlug) ?>"><?= $e($item['title']) ?></a></h3><p><?= $e($item['intro']) ?></p><small><?= $e($item['reading_time']) ?></small></div></article><?php endforeach; ?></div></section>
        <section class="ar-bagian"><h2><?= $e($judulLanjut) ?></h2><?php foreach ($lanjut as $blok) echo ArticleData::render($blok); ?></section>
        <section class="ar-bagian" aria-labelledby="topik-title"><h2 id="topik-title">Topik lainnya</h2><nav class="ar-pilih ar-pilih-topik" aria-label="Topik artikel"><?php foreach (ArticleData::TEMA as $kunci => [$judul]): if ($kunci !== $tema): ?><a class="ar-<?= $kunci ?>" href="<?= ArticleData::temaPath($kunci) ?>"><?= $ikonTopik($kunci) ?><span><?= $e($judul) ?></span></a><?php endif; endforeach; ?></nav></section>
    </div>
    <?php $ajakan(in_array($tema, ['pengantin', 'neptu'], true)); ?>
</div>
