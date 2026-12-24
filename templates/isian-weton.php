<?php /** Isian tanggal dan jam lahir satu orang, dipakai beranda dan cek weton. $isian: nilai yang sudah diketik. */ ?>
<fieldset>
    <legend>Tanggal lahir</legend>
    <div class="tanggal-group">
        <input type="text" name="tanggal" inputmode="numeric" pattern="[0-9]*" maxlength="2" placeholder="17" aria-label="Tanggal" required value="<?= $e($isian['tanggal']) ?>">
        <select name="bulan" aria-label="Bulan" required><option value="">Bulan</option><?php foreach (BirthArticle::BULAN as $angka => $nama): ?><option value="<?= $angka ?>"<?= $isian['bulan'] === (string) $angka ? ' selected' : '' ?>><?= $nama ?></option><?php endforeach; ?></select>
        <input type="text" name="tahun" inputmode="numeric" pattern="[0-9]*" maxlength="4" placeholder="1998" aria-label="Tahun" required value="<?= $e($isian['tahun']) ?>">
    </div>
</fieldset>
<fieldset>
    <legend>Jam lahir</legend>
    <div class="jd-waktu">
        <?php foreach (['siang' => ['matahari', 'Pagi sampai sore', 'Sebelum 18.00'], 'malam' => ['bulan', 'Malam', '18.00 ke atas']] as $nilai => [$gambar, $nama, $jam]): ?>
        <label><input type="radio" name="waktu" value="<?= $nilai ?>" required<?= $isian['waktu'] === $nilai ? ' checked' : '' ?>><span><?= $ikon($gambar) ?><b><?= $nama ?></b><small><?= $jam ?></small></span></label>
        <?php endforeach; ?>
    </div>
</fieldset>
