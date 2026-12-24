<?php
/** Kartu artikel tanggal lahir. Butuh $newsDate; $newsLead untuk berita utama, $newsTag untuk tag judul. */
$newsNeptu = BirthArticle::neptu($newsDate);
$newsTag ??= 'h3';
?>
<article class="ar-berita<?= !empty($newsLead) ? ' ar-berita-utama' : '' ?> ar-<?= strtolower($newsNeptu['pasaran']) ?>">
    <div class="ar-berita-gambar" aria-hidden="true"><div><small><?= BirthArticle::label($newsDate) ?></small><strong><?= $newsNeptu['weton'] ?></strong></div><div class="ar-koin"><span>Neptu</span><strong><?= $newsNeptu['totalNeptu'] ?></strong></div></div>
    <div class="ar-berita-isi">
        <?php if (!empty($newsLead)): ?><p class="ar-label">Ulang tahun hari ini</p><?php endif; ?>
        <<?= $newsTag ?>><a href="<?= BirthArticle::path($newsDate) ?>"><?= htmlspecialchars(BirthArticle::title($newsDate)) ?></a></<?= $newsTag ?>>
        <p><?= htmlspecialchars(BirthArticle::excerpt($newsDate)) ?></p>
        <small><?= BirthArticle::WAKTU_BACA ?></small>
    </div>
</article>
