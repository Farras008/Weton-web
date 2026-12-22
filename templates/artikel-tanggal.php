<?php
/** Isi artikel tanggal lahir. Memakai gaya yang sama dengan hasil perhitungan weton. */
$e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$n = $birthArticle['neptu'];
$label = $birthArticle['label'];
$tgl = $birthArticle['date']->format('j');
$watak = $birthArticle['weton'];
$watakTanggal = $birthArticle['tanggal'];
$malam = $birthArticle['malam'];
$jawa = $birthArticle['jawa'];
?>
<article class="weton-detail birth-article">
    <nav class="birth-breadcrumb" aria-label="Lokasi halaman"><a href="/">Home</a> / <a href="<?= ArticleData::listingPath() ?>">Artikel</a> / <a href="<?= BirthArticle::yearPath((int) $birthArticle['date']->format('Y')) ?>">Weton <?= $birthArticle['date']->format('Y') ?></a> / <a href="<?= BirthArticle::monthPath((int) $birthArticle['date']->format('Y'), (int) $birthArticle['date']->format('n')) ?>"><?= BirthArticle::BULAN[(int) $birthArticle['date']->format('n')] ?></a></nav>
    <header class="detail-intro">
        <p class="eyebrow">Weton kelahiran</p>
        <h1><?= $e($birthArticle['title']) ?></h1>
        <p>Orang yang lahir pada <?= $e($label) ?> sebelum pukul 18.00 memiliki weton <a href="<?= BirthArticle::wetonPath($n['weton']) ?>"><strong><?= $e($n['weton']) ?></strong></a> dengan neptu <strong><?= $n['totalNeptu'] ?></strong>. <?= $e($watak['ringkas']) ?> Begitulah gambaran singkatnya dalam Primbon Jawa. Berikut penjelasan lengkapnya, mulai dari hitungan neptu sampai jadwal wetonannya.</p>
    </header>

    <div class="detail-grid">
        <section class="neptu-section" aria-labelledby="neptu-title">
            <div class="neptu-heading"><span aria-hidden="true">✦</span><div><h2 id="neptu-title">Perhitungan neptu</h2><p>Nilai dasar hari dan pasaran kelahiran.</p></div></div>
            <div class="neptu-math" aria-label="<?= $n['neptuHari'] ?> ditambah <?= $n['neptuPasaran'] ?> sama dengan <?= $n['totalNeptu'] ?>">
                <div><small><?= $e($n['hari']) ?></small><strong><?= $n['neptuHari'] ?></strong></div><span aria-hidden="true">+</span>
                <div><small><?= $e($n['pasaran']) ?></small><strong><?= $n['neptuPasaran'] ?></strong></div><span aria-hidden="true">=</span>
                <div class="neptu-total"><small>Total neptu</small><strong><?= $n['totalNeptu'] ?></strong></div>
            </div>
            <p class="neptu-caption"><strong><?= $e($n['weton']) ?></strong> memiliki total neptu <strong><?= $n['totalNeptu'] ?></strong>.</p>
        </section>
        <section class="kejayaan-card" aria-labelledby="fakta-title">
            <h2 id="fakta-title">Fakta tanggal</h2>
            <p class="arah-value"><?= $e($n['hari']) ?>, <?= $e($label) ?></p>
            <p class="kejayaan-copy">Ini adalah hari ke-<?= $birthArticle['hariKe'] ?> pada tahun <?= $birthArticle['date']->format('Y') ?>, dengan pasaran <?= $e($n['pasaran']) ?>. Dalam kalender Jawa, tanggalnya <?= $e($jawa['tanggal'] . ' ' . $jawa['bulan'] . ' ' . $jawa['tahun']) ?>, tahun <?= $e($jawa['namaTahun']) ?>.</p>
            <div class="arah-chips"><span>Hari: <?= $e($n['hari']) ?></span><span>Pasaran: <?= $e($n['pasaran']) ?></span><span>Wuku: <?= $e($jawa['wuku']) ?></span></div>
        </section>
    </div>
    <div class="birth-prose">
        <p>Weton adalah pertemuan antara hari dan pasaran. Hari berulang setiap tujuh hari, sedangkan pasaran berulang setiap lima hari: Legi, Pahing, Pon, Wage, dan Kliwon. Pada <?= $e($label) ?>, putaran itu bertemu di <?= $e($n['hari']) ?> dan <?= $e($n['pasaran']) ?>.</p>
        <p>Setiap hari dan pasaran punya nilai. <?= $e($n['hari']) ?> bernilai <?= $n['neptuHari'] ?> dan <?= $e($n['pasaran']) ?> bernilai <?= $n['neptuPasaran'] ?>, sehingga jumlahnya <?= $n['totalNeptu'] ?>. Angka inilah yang disebut neptu. Orang Jawa memakainya sebagai dasar banyak hitungan, dari mencari hari baik sampai melihat kecocokan pasangan.</p>
    </div>

    <section class="watak-kelahiran-section" aria-labelledby="watak-title">
        <div class="watak-kelahiran-intro"><p class="eyebrow">Primbon Jawa No. 100</p><h2 id="watak-title">Watak kelahiran <?= $e($n['weton']) ?></h2><p>Gambaran sifat menurut hari dan pasaran kelahiran. Baca juga <a href="<?= BirthArticle::wetonPath($n['weton']) ?>">pembahasan weton <?= $e($n['weton']) ?></a>.</p></div>
        <article class="watak-kelahiran-card">
            <div class="weton-name"><p>Weton kelahiran</p><h3><?= $e($n['weton']) ?></h3></div>
            <div class="watak-kelahiran-body">
                <p class="petikan-label">Inti watak</p>
                <blockquote><?= $e($watak['ringkas']) ?></blockquote>
                <p class="makna-label">Makna</p>
                <?php foreach ($watak['uraian'] as $paragraf): ?><p class="watak-kelahiran-makna"><?= $e($paragraf) ?></p><?php endforeach; ?>
            </div>
        </article>
    </section>

    <section class="watak-bayi-section" aria-labelledby="tanggal-title">
        <div class="watak-bayi-intro"><p class="eyebrow">Primbon Jawa No. 101</p><h2 id="tanggal-title">Arti lahir tanggal <?= $tgl ?></h2><p>Selain weton, angka tanggal lahir juga punya bacaan sendiri.</p></div>
        <?php if ($watakTanggal !== null): ?>
        <article class="watak-kelahiran-card watak-tanggal-card">
            <div class="weton-name"><p>Tanggal lahir</p><h3>Tanggal <?= $tgl ?></h3></div>
            <div class="watak-kelahiran-body">
                <p class="petikan-label">Inti watak</p>
                <blockquote><?= $e($watakTanggal['ringkas']) ?></blockquote>
                <p class="makna-label">Makna</p>
                <?php foreach ($watakTanggal['uraian'] as $paragraf): ?><p class="watak-kelahiran-makna"><?= $e($paragraf) ?></p><?php endforeach; ?>
            </div>
        </article>
        <?php else: ?>
        <div class="watak-bayi-unavailable">Primbon hanya memuat watak untuk tanggal 1 sampai 30, sebab bulan dalam kalender Jawa berumur 29 atau 30 hari. Karena itu, kelahiran tanggal 31 tidak punya bacaan khusus. Gambaran wataknya mengikuti weton <?= $e($n['weton']) ?>.</div>
        <?php endif; ?>
    </section>

    <section class="watak-section" aria-labelledby="paduan-title">
        <div class="watak-intro"><p class="eyebrow">Kesimpulan</p><h2 id="paduan-title">Kekuatan dan hal yang perlu dijaga</h2><p>Rangkuman bacaan untuk kelahiran <?= $e($label) ?>.</p></div>
        <div class="watak-grid">
            <article class="watak-card"><p class="watak-label">Kekuatan</p><h3>Yang bisa diandalkan</h3><p class="makna-copy"><?= $e($birthArticle['perpaduan'][0]) ?></p></article>
            <article class="watak-card"><p class="watak-label">Pengingat</p><h3>Yang perlu dijaga</h3><p class="makna-copy"><?= $e($birthArticle['perpaduan'][1]) ?></p></article>
        </div>
    </section>

    <section class="watak-section" aria-labelledby="wetonan-title">
        <div class="watak-intro"><p class="eyebrow">Kalender weton</p><h2 id="wetonan-title">Jadwal wetonan</h2><p>Weton yang sama datang lagi setiap 35 hari.</p></div>
        <div class="birth-prose">
            <p>Wetonan adalah hari ketika weton lahir berulang. Untuk kelahiran <?= $e($label) ?>, <?= $e($n['weton']) ?> pertama setelah lahir jatuh pada <strong><?= $e(BirthArticle::label($birthArticle['wetonan'][0])) ?></strong>. Bayi yang berumur 35 hari biasanya dirayakan dengan selamatan yang disebut selapanan.</p>
            <p>Berikut sepuluh wetonan pertamanya:</p>
            <ul class="birth-dates"><?php foreach ($birthArticle['wetonan'] as $w): ?><li><?= $e(BirthArticle::label($w)) ?></li><?php endforeach; ?></ul>
            <?php if ($birthArticle['ulangTahun'] !== []): ?>
            <p>Ada juga momen yang lebih jarang, yaitu ketika ulang tahun jatuh tepat pada <?= $e($n['weton']) ?>. Untuk tanggal lahir ini, waktunya adalah:</p>
            <ul class="birth-dates"><?php foreach ($birthArticle['ulangTahun'] as $u): ?><li><?= $e(BirthArticle::label($u['date'])) ?> <small>usia <?= $u['usia'] ?> tahun</small></li><?php endforeach; ?></ul>
            <?php endif; ?>
        </div>
    </section>

    <section class="watak-section" aria-labelledby="malam-title">
        <div class="watak-intro"><p class="eyebrow">Waktu kelahiran</p><h2 id="malam-title">Kalau lahir malam hari</h2></div>
        <div class="birth-prose">
            <p>Dalam hitungan Jawa, hari berganti saat matahari terbenam, bukan tengah malam. Di Weton Online, batasnya memakai pukul 18.00. Jadi, orang yang lahir pada <?= $e($label) ?> pukul 18.00 atau setelahnya mengikuti weton hari berikutnya, yaitu <strong><?= $e($malam['neptu']['weton']) ?></strong> dengan neptu <strong><?= $malam['neptu']['totalNeptu'] ?></strong>.</p>
            <p><?php if (BirthArticle::isPublished($malam['date'])): ?>Bacaan wataknya bisa dilihat di artikel <a href="<?= BirthArticle::path($malam['date']) ?>">weton <?= $e(BirthArticle::label($malam['date'])) ?></a>. <?php endif; ?>Kalau tidak yakin dengan jam lahirmu, coba tanyakan kepada orang tua atau lihat di surat keterangan lahir.</p>
        </div>
    </section>

    <section class="page-callout birth-callout"><h2>Mau pembacaan yang lebih lengkap?</h2><p>Artikel ini baru membahas dasar wetonmu. Laporan lengkap membuka arah kejayaan, perbintangan, fase rezeki per enam tahun, serta neptu pasangan yang selaras, disesuaikan dengan tanggal dan waktu lahirmu.</p><a class="text-button" href="/#hitung-weton">Hitung Weton Lengkap <span aria-hidden="true">→</span></a></section>

    <nav class="birth-pager" aria-label="Tanggal lain">
        <?php if (BirthArticle::isPublished($birthArticle['sebelum'])): ?><a rel="prev" href="<?= BirthArticle::path($birthArticle['sebelum']) ?>"><small>Sebelumnya</small><?= $e(BirthArticle::label($birthArticle['sebelum'])) ?></a><?php endif; ?>
        <?php if (BirthArticle::isPublished($birthArticle['sesudah'])): ?><a rel="next" href="<?= BirthArticle::path($birthArticle['sesudah']) ?>"><small>Berikutnya</small><?= $e(BirthArticle::label($birthArticle['sesudah'])) ?></a><?php endif; ?>
    </nav>
    <footer class="watak-kelahiran-source"><p>Sumber: Kitab Primbon Betaljemur Adammakna, No. 100 dan No. 101. Uraian ditulis ulang dan dimaknai dalam bahasa masa kini.</p><p>Bacaan ini bagian dari tradisi Jawa untuk bahan renungan, bukan penilaian ilmiah atau kepastian tentang seseorang.</p></footer>
</article>
