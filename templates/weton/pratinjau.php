<?php
/** Bagian gratis: weton, neptu, tanggal Jawa, wuku, dan wetonan berikutnya, disusul isi yang terkunci dan tombol bayar. */
$kunci = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>';
$hariWeton = $waktu === 'malam' ? $lahir->modify('+1 day') : $lahir;
$n = BirthArticle::neptu($hariWeton);
$jarak = (int) $hariWeton->diff($kini)->format('%r%a');
$lewat = max(0, intdiv($jarak, 35));
$berikut = $jarak < 0 ? $hariWeton : $hariWeton->modify('+' . (int) ceil($jarak / 35) * 35 . ' days');
$jawa = $hariWeton->format('Y-m-d') >= '1936-03-24' ? KalenderJawa::get($hariWeton) : null;
$fakta = array_filter([
    'Tanggal Jawa' => $jawa ? ["{$jawa['tanggal']} {$jawa['bulan']} {$jawa['tahun']}", "Tahun {$jawa['namaTahun']}"] : null,
    'Wuku' => [KalenderJawa::wuku($hariWeton), 'Satu dari 30 wuku'],
    'Wetonan berikutnya' => [$berikut == $kini ? 'Hari ini' : $tglTeks($berikut), 'Datang setiap 35 hari'],
    'Wetonan terlewati' => [number_format($lewat, 0, ',', '.') . ' kali', 'Sejak kamu lahir'],
]);
?>
<section class="weton-detail service-result-complete jd-hasil" id="hasil" tabindex="-1" aria-labelledby="hasil-judul">
    <header class="detail-intro"><p class="eyebrow">Weton kelahiranmu</p><h2 id="hasil-judul">Kamu lahir pada <?= $e($n['weton']) ?></h2></header>
    <div class="jd-temu">
        <div class="jd-orang"><?= $ikon($gambarHari[$n['hari']]) ?><p>Hari</p><h3><?= $e($n['hari']) ?></h3><span>Bernilai <strong><?= $n['neptuHari'] ?></strong></span></div>
        <div class="jd-jumlah"><span>Neptumu</span><strong><?= $n['totalNeptu'] ?></strong></div>
        <div class="jd-orang"><?= $ikon('wuku') ?><p>Pasaran</p><h3><?= $e($n['pasaran']) ?></h3><span>Bernilai <strong><?= $n['neptuPasaran'] ?></strong></span></div>
    </div>
    <dl class="cw-fakta"><?php foreach ($fakta as $nama => [$isi, $ket]): ?><div><dt><?= $nama ?></dt><dd><?= $e($isi) ?></dd><dd><?= $e($ket) ?></dd></div><?php endforeach; ?></dl>
    <p class="bd-awal"><?= $waktu === 'malam' ? 'Kamu lahir ' . $e($tglTeks($lahir)) . ' malam. Hari Jawa berganti saat matahari terbenam, jadi wetonmu mengikuti hari berikutnya. ' : '' ?>Hari <?= $e($n['hari']) ?> bernilai <?= $n['neptuHari'] ?> dan pasaran <?= $e($n['pasaran']) ?> bernilai <?= $n['neptuPasaran'] ?>. Jumlahnya <?= $n['totalNeptu'] ?>, dan angka itulah yang dibawa ke hampir semua hitungan Primbon: watak, pekerjaan, rezeki, sampai jodoh.</p>
    <div class="jd-beli">
        <div>
            <h3>Isi hasil lengkapmu</h3>
            <ul><?php foreach (['Benang merah: sifat yang paling sering disebut kitab tentangmu', 'Watak dari hari, pasaran, neptu, dan tanggal lahir', 'Wuku, perbintangan, dan tiga perlambang jalan hidup', 'Pekerjaan yang sejalan dan arah kejayaanmu', 'Musim rezeki setiap enam tahun', 'Kalender pribadi: tanggal, jam, dan arah baik', 'Neptu pasangan yang paling selaras denganmu'] as $isi): ?><li><?= $kunci ?><span><?= $isi ?></span></li><?php endforeach; ?></ul>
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
