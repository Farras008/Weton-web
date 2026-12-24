<?php
/** Halaman utama artikel, bergaya majalah. */
require __DIR__ . '/alat-artikel.php';
require_once __DIR__ . '/../lib/Beranda.php';
$hariIni = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
$feed = BirthArticle::feed($hariIni, 13);
$gambarPanduan = ['hari', 'neptu', 'penanggalan', 'neptu', 'anak'];
?>
<div class="ar ar-panduan">
    <?php $muka([], 'Artikel', 'Kabar Weton', 'Cerita, watak, dan hitungan dari Primbon serta kalender Jawa. Mulai dari topik yang kamu suka, atau cari tanggal lahirmu.', count(ArticleData::artikelTema()) . ' artikel dalam ' . count(ArticleData::TEMA) . ' topik', $lingkar($ikonTopik('hari'))); ?>
    <div class="ar-lembar">
        <div class="ar-atas">
            <section aria-label="Artikel utama"><?php $newsDate = $feed[0]; $newsLead = true; $newsTag = 'h2'; require __DIR__ . '/kartu-berita.php'; ?></section>
            <aside class="ar-pandu" aria-labelledby="panduan-title"><h2 id="panduan-title">Baru kenal weton?</h2><ol><?php $i = 0; foreach (ArticleData::ARTICLES as $itemSlug => $item): ?><li><span class="ar-petak" aria-hidden="true"><?= $ikonTopik($gambarPanduan[$i++] ?? 'hari') ?></span><div><small><?= $e($item['category']) ?></small><h3><a href="<?= $e(ArticleData::path($itemSlug)) ?>"><?= $e($item['title']) ?></a></h3></div></li><?php endforeach; ?></ol></aside>
        </div>
        <section class="ar-bagian" aria-labelledby="cerita-title"><h2 id="cerita-title">Cerita pilihan hari ini</h2><div class="ar-berita-daftar ar-lima"><?php foreach (Beranda::cerita($hariIni) as $itemSlug => $item): ?><article class="ar-berita ar-<?= $item['tema'] ?>"><div class="ar-berita-gambar" aria-hidden="true"><?= $gambarArtikel($itemSlug, $item['tema']) ?></div><div class="ar-berita-isi"><p class="ar-label"><?= $e($item['category']) ?></p><h3><a href="<?= ArticleData::path($itemSlug) ?>"><?= $e($item['title']) ?></a></h3><p><?= $e($item['intro']) ?></p><small><?= $e($item['reading_time']) ?></small></div></article><?php endforeach; ?></div></section>
        <section class="ar-bagian" aria-labelledby="topik-title"><h2 id="topik-title">Jelajahi Primbon dan budaya Jawa</h2><div class="ar-topik"><?php foreach (ArticleData::TEMA as $kunci => [$nama, $ringkas]): ?><a class="ar-<?= $kunci ?>" href="<?= ArticleData::temaPath($kunci) ?>"><?= $ikonTopik($kunci) ?><strong><?= $e($nama) ?></strong><span><?= $e($ringkas) ?></span><small><?= count(ArticleData::tema($kunci)) ?> artikel</small></a><?php endforeach; ?></div></section>
        <section class="ar-bagian" aria-labelledby="arsip-title"><h2 id="arsip-title">Cari menurut tahun lahir</h2><nav class="ar-pilih ar-pilih-tahun" aria-label="Tahun lahir"><?php foreach (BirthArticle::TAHUN_TERBIT as $year): ?><a href="<?= BirthArticle::yearPath($year) ?>"><?= $year ?></a><?php endforeach; ?></nav></section>
        <section class="ar-bagian" aria-labelledby="feed-title"><h2 id="feed-title">Artikel weton kelahiran</h2><div class="ar-berita-daftar"><?php $newsLead = false; $newsTag = 'h3'; foreach (array_slice($feed, 1) as $newsDate) require __DIR__ . '/kartu-berita.php'; ?></div></section>
    </div>
    <?php $ajakan(); ?>
</div>
