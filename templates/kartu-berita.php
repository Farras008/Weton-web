<?php
/** Kartu artikel tanggal lahir bergaya berita. Butuh $newsDate; $newsLead untuk berita utama, $newsTag untuk tag judul. */
$newsNeptu = BirthArticle::neptu($newsDate);
$newsTag ??= 'h3';
?>
<article class="news-card<?= !empty($newsLead) ? ' news-lead' : '' ?>">
    <div class="news-thumb news-thumb-<?= strtolower($newsNeptu['pasaran']) ?>" aria-hidden="true"><small><?= BirthArticle::label($newsDate) ?></small><strong><?= $newsNeptu['weton'] ?></strong><span>Neptu <?= $newsNeptu['totalNeptu'] ?></span></div>
    <div class="news-body">
        <p class="news-category">Weton Kelahiran</p>
        <<?= $newsTag ?>><a href="<?= BirthArticle::path($newsDate) ?>"><?= htmlspecialchars(BirthArticle::title($newsDate)) ?></a></<?= $newsTag ?>>
        <p class="news-excerpt"><?= htmlspecialchars(BirthArticle::excerpt($newsDate)) ?></p>
        <p class="news-meta">Weton Online · <?= BirthArticle::WAKTU_BACA ?></p>
    </div>
</article>
