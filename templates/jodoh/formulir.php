<?php
/** Tampilan awal cek jodoh: pasangan pengantin, lingkaran neptu yang terisi sambil mengetik (assets/js/formulir-weton.js), dan dua kelahiran. */
require __DIR__ . '/../tokoh.php';
?>
<article class="jd-halaman">
    <header class="jd-panggung">
        <?php $tokoh('pria'); ?>
        <div class="jd-judul">
            <h1>Cek <em>jodoh</em></h1>
            <p>Dulu, sebelum lamaran, orang tua Jawa menanyakan weton kedua calon. Isi dua tanggal lahir, lalu kami bacakan pertemuan kalian lewat tujuh hitungan kitab.</p>
        </div>
        <?php $tokoh('wanita'); ?>
    </header>

    <form class="jd-form" id="isi-data" method="post" action="/cek-kecocokan-jodoh.php#hasil">
        <div class="jd-cincin" data-jumlah data-kosong="?" aria-hidden="true"><span data-kosong="Neptu">Neptu</span><strong>?</strong></div>
        <?php foreach (['pria', 'wanita'] as $peran): ?>
        <fieldset data-orang="<?= $peran ?>">
            <legend>Pihak <?= $peran ?></legend>
            <output aria-live="polite" data-kosong="Isi tanggalnya, wetonnya muncul di sini">Isi tanggalnya, wetonnya muncul di sini</output>
            <label for="<?= $peran ?>_tanggal">Tanggal lahir</label>
            <div class="tanggal-group">
                <input type="text" name="<?= $peran ?>_tanggal" id="<?= $peran ?>_tanggal" inputmode="numeric" pattern="[0-9]*" maxlength="2" placeholder="17" aria-label="Tanggal lahir <?= $peran ?>" required value="<?= $e($input[$peran . '_tanggal']) ?>">
                <select name="<?= $peran ?>_bulan" aria-label="Bulan lahir <?= $peran ?>" required><option value="">Bulan</option><?php foreach ($bulanList as $angka => $nama): ?><option value="<?= $angka ?>"<?= $input[$peran . '_bulan'] === (string) $angka ? ' selected' : '' ?>><?= $nama ?></option><?php endforeach; ?></select>
                <input type="text" name="<?= $peran ?>_tahun" inputmode="numeric" pattern="[0-9]*" maxlength="4" placeholder="1998" aria-label="Tahun lahir <?= $peran ?>" required value="<?= $e($input[$peran . '_tahun']) ?>">
            </div>
            <p id="<?= $peran ?>_waktu_label">Jam lahir</p>
            <div class="jd-waktu" role="radiogroup" aria-labelledby="<?= $peran ?>_waktu_label">
                <?php foreach (['siang' => ['matahari', 'Pagi sampai sore', 'Sebelum 18.00'], 'malam' => ['bulan', 'Malam', '18.00 ke atas']] as $nilai => [$gambar, $nama, $jam]): ?>
                <label><input type="radio" name="<?= $peran ?>_waktu" value="<?= $nilai ?>" required<?= $input[$peran . '_waktu'] === $nilai ? ' checked' : '' ?>><span><?= $ikon($gambar) ?><b><?= $nama ?></b><small><?= $jam ?></small></span></label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <?php endforeach; ?>
        <button type="submit"><?= PaymentService::JODOH_BERBAYAR ? 'Lihat pertemuan weton kalian' : 'Buka hasil lengkap kalian' ?> <span class="button-arrow" aria-hidden="true">→</span></button>
        <p class="jd-kaki"><?= PaymentService::JODOH_BERBAYAR ? "Pertemuan weton bisa dilihat gratis. Hasil lengkapnya $harga, sekali bayar." : 'Hasil lengkapnya sedang gratis.' ?></p>
    </form>
    <?php if ($error !== ''): ?><div class="error jd-galat" id="hasil" tabindex="-1" role="alert"><?= $e($error) ?></div><?php endif; ?>
</article>
