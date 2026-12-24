<?php
/** Artikel tema Primbon dan artikel panduan ($article). */
require __DIR__ . '/alat-artikel.php';
$temaArtikel = $article['tema'] ?? 'panduan';
$gambarPanduan = ['apa-itu-weton' => 'hari', 'cara-menghitung-weton-kelahiran' => 'neptu', 'arti-pasaran-jawa' => 'penanggalan', 'neptu-dalam-primbon-jawa' => 'neptu', 'godaan-terhadap-bayi-menurut-tradisi-jawa' => 'anak'];
$gambar = isset($article['tema']) ? $gambarArtikel($article['slug'], $temaArtikel) : $ikonTopik($gambarPanduan[$article['slug']] ?? 'hari');
$terkait = isset($article['tema']) ? ArticleData::terkait($article) : array_diff_key(ArticleData::ARTICLES, [$article['slug'] => 1]);
$jejakAtas = [['Artikel', ArticleData::listingPath()]];
if (isset($article['tema'])) $jejakAtas[] = [$article['category'], ArticleData::temaPath($temaArtikel)];
?>
<article class="ar ar-<?= $temaArtikel ?>">
    <?php $muka($jejakAtas, $article['category'], $article['title'], $e($article['intro']), $article['reading_time'], $lingkar($gambar)); ?>
    <div class="ar-lembar ar-berdua">
        <aside class="ar-samping">
            <nav class="ar-isi" aria-labelledby="daftar-isi"><h2 id="daftar-isi">Di artikel ini</h2><ol><?php foreach ($article['sections'] as $i => [$heading]): if ($bagianPendek($article['sections'], $i)) continue; ?><li><a href="#bagian-<?= $i + 1 ?>"><?= $e($heading) ?></a></li><?php endforeach; ?></ol></nav>
            <a class="ar-cepat" href="<?= $temaArtikel === 'pengantin' ? '/cek-kecocokan-jodoh.php' : '/cek-weton.php' ?>"><?= $ikon($temaArtikel === 'pengantin' ? 'dua' : 'wuku') ?><span><strong><?= $temaArtikel === 'pengantin' ? 'Cek Jodoh' : 'Cek Weton' ?></strong>Gratis dari tanggal lahir</span></a>
        </aside>
        <div class="ar-bacaan">
            <?php $isiArtikel($article['sections'], $article['tema'] ?? $gambarPanduan[$article['slug']] ?? 'hari'); ?>
            <aside class="ar-catatan"><strong>Baca dengan bijak</strong><p><?= isset($article['tema']) ? 'Tulisan ini disusun ulang dari Kitab Primbon Betaljemur Adammakna dan pengetahuan umum tentang tradisi Jawa. Isinya untuk mengenal budaya, bukan kepastian atau pengganti nasihat dokter dan ahli.' : 'Informasi ini membahas tradisi Jawa sebagai bahan pengetahuan dan refleksi, bukan kepastian atau nasihat profesional.' ?></p></aside>
        </div>
    </div>
    <?php $ajakan(in_array($temaArtikel, ['pengantin', 'neptu'], true)); ?>
    <section class="ar-terkait" aria-labelledby="terkait"><h2 id="terkait">Baca juga</h2><div><?php foreach ($terkait as $itemSlug => $item): ?><a href="<?= ArticleData::path($itemSlug) ?>"><span class="ar-petak"><?= isset($item['tema']) ? $gambarArtikel($itemSlug, $item['tema']) : $ikonTopik($gambarPanduan[$itemSlug] ?? 'hari') ?></span><span><small><?= $e($item['category']) ?></small><strong><?= $e($item['title']) ?></strong></span></a><?php endforeach; ?></div></section>
</article>
