<?php
/** Beranda di bawah form perhitungan. $sekarang boleh diisi untuk pengujian. */
require_once __DIR__ . '/../lib/Beranda.php';
require_once __DIR__ . '/../lib/Kalender.php';
$e = static fn(string|int $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$sekarang ??= new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
$kini = $sekarang->setTime(0, 0);
$tgl = static fn(DateTimeImmutable $d): string => $d->format('j') . ' ' . BirthArticle::BULAN[(int) $d->format('n')] . ' ' . $d->format('Y');
$n = BirthArticle::neptu($kini);
$j = KalenderJawa::get($kini);
$hijriah = KalenderHijriah::get($kini);
$besok = BirthArticle::neptu($kini->modify('+1 day'))['weton'];
[$awalBulan, $bulanBaru] = Beranda::bulanBerikutnya($kini);
$kliwon = BirthArticle::wetonBerikutnya('Jumat Kliwon', $kini, 1)[0];
$kalender = Beranda::kalender($kini) ?? Beranda::kalender($kini->modify('first day of next month'));
$pepatah = Beranda::pepatah($kini);
$cerita = Beranda::cerita($kini);
$utama = array_key_first($cerita);
$urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
$urutanPasaran = ['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon'];
?>
<section class="hari-ini" aria-labelledby="hari-ini-judul">
    <div class="hari-ini-utama">
        <p class="hari-ini-tanggal">Hari ini, <?= $e($tgl($kini) . ($hijriah ? ' atau ' . $hijriah['teks'] : '')) ?></p>
        <h2 id="hari-ini-judul"><a href="<?= BirthArticle::wetonPath($n['weton']) ?>"><?= $e($n['weton']) ?></a></h2>
        <p class="hari-ini-watak"><?= $e(ArtikelWatakWeton::get($n['weton'])['ringkas']) ?></p>
        <p class="hari-ini-malam"><?= (int) $sekarang->format('G') >= 18 ? 'Matahari sudah terbenam, jadi menurut hitungan Jawa malam ini sudah masuk ' : 'Setelah pukul 18.00, hitungan Jawa masuk ' ?><strong><?= $e($besok) ?></strong>.</p>
        <p class="hari-ini-kalender"><a href="<?= Kalender::path() ?>">Buka kalender Masehi, Hijriah, dan Jawa</a></p>
    </div>
    <dl class="hari-ini-data">
        <div><dt>Neptu</dt><dd><a href="<?= ArticleData::path('neptu-' . $n['totalNeptu']) ?>"><?= $n['totalNeptu'] ?></a></dd></div>
        <div><dt>Tanggal Jawa</dt><dd><a href="<?= ArticleData::path('bulan-' . str_replace(' ', '-', strtolower($j['bulan']))) ?>"><?= $e($j['tanggal'] . ' ' . $j['bulan'] . ' ' . $j['tahun']) ?></a></dd></div>
        <div><dt>Wuku</dt><dd><a href="<?= ArticleData::path('wuku-' . strtolower($j['wuku'])) ?>"><?= $e($j['wuku']) ?></a></dd></div>
        <div><dt>Mangsa</dt><dd><a href="<?= ArticleData::path('pranata-mangsa') ?>"><?= $e(Beranda::mangsa($kini)) ?></a></dd></div>
        <div><dt>Jumat Kliwon <?= $kliwon == $kini ? '' : 'berikutnya' ?></dt><dd><?= $kliwon == $kini ? 'Hari ini' : $e($tgl($kliwon)) ?></dd></div>
        <div><dt>1 <?= $e($bulanBaru['bulan'] . ' ' . $bulanBaru['tahun']) ?></dt><dd><?= $e($tgl($awalBulan)) ?></dd></div>
    </dl>
    <ol class="hari-ini-pekan" aria-label="Lima hari berikutnya"><?php for ($i = 1; $i <= 5; $i++): $d = $kini->modify("+$i days"); $w = BirthArticle::neptu($d); ?>
        <li><a href="<?= BirthArticle::wetonPath($w['weton']) ?>"><small><?= $i === 1 ? 'Besok' : $e($d->format('j') . ' ' . BirthArticle::BULAN[(int) $d->format('n')]) ?></small><strong><?= $e($w['weton']) ?></strong><span>Neptu <?= $w['totalNeptu'] ?></span></a></li><?php endfor; ?>
    </ol>
</section>

<section class="weton-detail news-page beranda-cerita" aria-labelledby="cerita-judul">
    <header class="news-masthead"><h2 id="cerita-judul">Cerita pilihan hari ini</h2><p>Lima bacaan dari Primbon dan tradisi Jawa. Besok gilirannya berganti.</p></header>
    <div class="beranda-cerita-isi">
        <article class="cerita-utama">
            <div class="cerita-gambar"><?php $ikonTema = $cerita[$utama]['tema']; require __DIR__ . '/ikon-tema.php'; ?></div>
            <p class="news-category"><?= $e($cerita[$utama]['category']) ?></p>
            <h3><a href="<?= ArticleData::path($utama) ?>"><?= $e($cerita[$utama]['title']) ?></a></h3>
            <p><?= $e($cerita[$utama]['intro']) ?></p>
            <p class="news-meta"><?= $e($cerita[$utama]['reading_time']) ?></p>
        </article>
        <div class="cerita-lain"><?php foreach (array_slice($cerita, 1, null, true) as $slugCerita => $a): ?>
            <article><?php $ikonTema = $a['tema']; require __DIR__ . '/ikon-tema.php'; ?><div><p class="news-category"><?= $e($a['category']) ?></p><h3><a href="<?= ArticleData::path($slugCerita) ?>"><?= $e($a['title']) ?></a></h3><p class="news-meta"><?= $e($a['reading_time']) ?></p></div></article><?php endforeach; ?>
        </div>
    </div>
    <blockquote class="article-quote"><strong><?= $e($pepatah[0]) ?></strong><p><?= $e($pepatah[1]) ?></p></blockquote>
</section>

<section class="peta-weton" aria-labelledby="peta-judul">
    <div class="peta-teks">
        <h2 id="peta-judul">Tiga puluh lima weton dalam satu tabel</h2>
        <p>Tujuh hari bertemu lima pasaran. Cari baris hari lahirmu, geser ke pasarannya, lalu ketuk angkanya untuk membaca watak dan ceritanya. Angka itu neptunya, makin terang warnanya makin besar neptunya. Kotak kuning adalah weton hari ini.</p>
        <p><a href="<?= ArticleData::path('cara-menghitung-weton-kelahiran') ?>">Belum tahu wetonmu? Ini cara menghitungnya</a></p>
    </div>
    <table>
        <thead><tr><td></td><?php foreach ($urutanPasaran as $p): ?><th scope="col"><?= $p ?></th><?php endforeach; ?></tr></thead>
        <tbody><?php foreach ($urutanHari as $h): ?><tr><th scope="row"><?= $h ?></th><?php foreach ($urutanPasaran as $p): $w = BirthArticle::neptuWeton("$h $p"); $aktif = $w['weton'] === $n['weton']; ?><td><a href="<?= BirthArticle::wetonPath($w['weton']) ?>" style="--n:<?= $w['totalNeptu'] - 7 ?>" aria-label="<?= $e($w['weton'] . ', neptu ' . $w['totalNeptu'] . ($aktif ? ', hari ini' : '')) ?>"<?= $aktif ? ' class="aktif"' : '' ?>><?= $w['totalNeptu'] ?></a></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
    </table>
</section>

<section class="weton-detail news-page beranda-topik" id="panduan" aria-labelledby="topik-judul">
    <header class="news-masthead"><h2 id="topik-judul">Mau baca tentang apa?</h2><p><?= count(ArticleData::artikelTema()) ?> artikel dalam <?= count(ArticleData::TEMA) ?> topik.</p></header>
    <div class="beranda-topik-isi">
        <nav class="topik-baris" aria-label="Topik artikel"><?php foreach (ArticleData::TEMA as $kunci => [$nama]): ?><a href="<?= ArticleData::temaPath($kunci) ?>"><?php $ikonTema = $kunci; require __DIR__ . '/ikon-tema.php'; ?><span><?= $e($nama) ?></span><small><?= count(ArticleData::tema($kunci)) ?></small></a><?php endforeach; ?></nav>
        <aside aria-labelledby="dasar-judul"><h3 id="dasar-judul">Baru kenal weton?</h3><ol><?php foreach (ArticleData::ARTICLES as $slugPanduan => $a): ?><li><a href="<?= ArticleData::path($slugPanduan) ?>"><?= $e($a['title']) ?></a></li><?php endforeach; ?></ol></aside>
    </div>
    <p class="beranda-lanjut"><a class="text-button" href="/artikel/">Lihat semua artikel</a><?php if ($kalender): ?><a href="<?= ArticleData::path($kalender) ?>"><?= $e(strtok(ArticleData::find($kalender)['title'], ':')) ?></a><?php endif; ?></p>
</section>

<section class="beranda-ajakan" aria-labelledby="ajakan-judul">
    <h2 id="ajakan-judul">Sekarang giliran wetonmu</h2>
    <p>Satu tanggal lahir membuka watak hari dan pasaran, arah kejayaan, perbintangan, gambaran rezeki tiap enam tahun, sampai kecocokan neptu pasangan.</p>
    <a href="#hitung-weton">Isi tanggal lahir</a>
</section>
