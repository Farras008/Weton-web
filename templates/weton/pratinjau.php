<?php
/** Bagian gratis: hanya bab Watak Bayi (Primbon No. 105 dan No. 101), disusul isi yang terkunci dan tombol bayar. */
$kunci = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>';
$n = BirthArticle::neptu($waktu === 'malam' ? $lahir->modify('+1 day') : $lahir);
$menurutNeptu = WatakBayi::get($n['totalNeptu']);
$menurutTanggal = WatakBayiTanggal::get((int) $lahir->format('j'));
$isiWatak = static fn(array $w): array => [['petikan', 'Petikan Primbon', ucfirst($w['sumber'])], ['Makna', $w['makna']]];
?>
<section class="weton-detail service-result-complete jd-hasil" id="hasil" tabindex="-1" aria-labelledby="hasil-judul">
    <header class="detail-intro"><p class="eyebrow">Kamu lahir pada <?= $e($n['weton']) ?></p><h2 id="hasil-judul">Watak bayi menurut Primbon</h2></header>
    <p class="bd-awal"><?= $waktu === 'malam' ? 'Kamu lahir ' . $e($tglTeks($lahir)) . ' malam. Hari Jawa berganti saat matahari terbenam, jadi wetonmu mengikuti hari berikutnya. ' : '' ?>Primbon Jawa membaca watak bayi dari <?= $menurutTanggal ? 'neptu dan tanggal lahirnya' : 'neptunya' ?>. Inilah yang tertulis untuk kelahiranmu. Kitab lama berbicara apa adanya, jadi baca petikannya bersama maknanya.</p>
    <?php $kartu($gambarHari[$n['hari']], 'Watak bayi menurut neptu', 'Neptu ' . $n['totalNeptu'], "{$n['hari']} {$n['neptuHari']} ditambah {$n['pasaran']} {$n['neptuPasaran']}", $isiWatak($menurutNeptu)); ?>
    <?php if ($menurutTanggal !== null) $kartu('kalender', 'Watak bayi menurut tanggal lahir', 'Tanggal ' . $lahir->format('j'), '', $isiWatak($menurutTanggal), 'bd-jaga'); ?>
    <div class="jd-beli">
        <div>
            <h3>Yang masih terkunci</h3>
            <ul><?php foreach (['Benang merah: sifat yang paling sering disebut kitab tentangmu', 'Watak dari hari, pasaran, dan perpaduan keduanya', 'Tanggal Jawa, wuku, perbintangan, dan tiga perlambang hidup', 'Pekerjaan yang sejalan dan arah kejayaanmu', 'Musim rezeki setiap enam tahun', 'Kalender pribadi: tanggal, jam, dan arah baik', 'Neptu pasangan yang paling selaras denganmu'] as $isi): ?><li><?= $kunci ?><span><?= $isi ?></span></li><?php endforeach; ?></ul>
        </div>
        <form data-kasera-payment-form data-produk="weton" method="post">
            <p>Sekali bayar</p><strong><?= $harga ?></strong>
            <input type="hidden" name="product" value="weton"><input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <input type="hidden" name="birth_date" value="<?= $lahir->format('Y-m-d') ?>"><input type="hidden" name="birth_time" value="<?= $e($waktu) ?>">
            <button type="submit">Buka hasil lengkap <span class="button-arrow" aria-hidden="true">→</span></button>
            <small>Bayar dengan QRIS dari bank atau dompet digital apa saja. Hasil terbuka setelah pembayaran masuk, tanpa email dan tanpa akun.</small>
        </form>
    </div>
</section>
