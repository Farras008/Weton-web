<?php
/** Tampilan awal cek jodoh: pasangan pengantin, lingkaran neptu yang terisi sambil mengetik (assets/js/jodoh.js), dan dua kelahiran. */
$melati = static function (array $titik): string {
    return '<g fill="#fffaf0" stroke="#d8c79c" stroke-width=".8">' . implode('', array_map(static fn(array $t): string => "<circle cx=\"$t[0]\" cy=\"$t[1]\" r=\"4\"/>", $titik)) . '</g>';
};
?>
<article class="jd-halaman">
    <header class="jd-panggung">
        <svg class="jd-tokoh" viewBox="0 0 240 270" aria-hidden="true">
            <path fill="#d9af56" opacity=".16" d="M12 270V128a108 108 0 0 1 216 0v142Z"/><path fill="none" stroke="#f0cf83" stroke-opacity=".55" stroke-width="1.5" d="M22 270V128a98 98 0 0 1 196 0v142"/>
            <path fill="#0a2c24" stroke="#d9af56" stroke-width="2" d="M26 272c2-46 26-62 66-72l28-8 28 8c40 10 64 26 66 72Z"/>
            <path fill="#c68c5f" d="M103 168h34v30l-17 15-17-15Z"/><path fill="#a87049" opacity=".55" d="M103 178c10 9 24 9 34 0v7c-10 9-24 9-34 0Z"/>
            <path fill="#123f34" stroke="#f0cf83" stroke-width="2.5" stroke-linejoin="round" d="m101 190 19 25 19-25 8 9-19 34v39h-16v-39l-19-34Z"/>
            <g fill="#f0cf83"><circle cx="120" cy="238" r="3"/><circle cx="120" cy="252" r="3"/><circle cx="120" cy="266" r="3"/></g>
            <path fill="none" stroke="#d9af56" stroke-width="1.6" stroke-linecap="round" d="M52 246c10-4 14-12 12-20 8 6 8 16 2 24M188 246c-10-4-14-12-12-20-8 6-8 16-2 24"/>
            <ellipse cx="84" cy="132" rx="6" ry="10" fill="#b97f54"/><ellipse cx="156" cy="132" rx="6" ry="10" fill="#b97f54"/>
            <path fill="#c68c5f" d="M85 112c0-22 14-32 35-32s35 10 35 32v20c0 26-17 46-35 46s-35-20-35-46Z"/>
            <path fill="#5c3415" stroke="#d9af56" stroke-width="1.8" stroke-linejoin="round" d="M81 118c-7-44 12-64 39-64s46 20 39 64c-8-14-22-20-39-8-17-12-31-6-39 8Z"/>
            <path fill="none" stroke="#e3bd68" stroke-width="1.5" stroke-linecap="round" d="M84 96c12-12 25-10 36 0 11-10 24-12 36 0M88 80c10-9 22-8 32 1 10-9 22-10 32-1M99 66c8-5 15-3 21 3 6-6 13-8 21-3"/>
            <g fill="none" stroke="#4d2d18" stroke-linecap="round" stroke-width="2.4"><path d="M95 124c5-4 11-4 15-1M130 123c4-3 10-3 15 1"/><path stroke-width="2" d="M97 134c4 4 9 4 12 0M131 134c3 4 8 4 12 0M120 136c-1 6-4 9-1 11h3"/><path stroke="#8a3f30" d="M110 158c6 5 14 5 20 0"/></g>
            <?= $melati([[92, 206], [90, 215], [91, 224], [95, 232], [148, 206], [150, 215], [149, 224], [145, 232]]) ?>
        </svg>
        <div class="jd-judul">
            <h1>Cek kecocokan <em>jodoh</em></h1>
            <p>Dulu, sebelum lamaran, orang tua Jawa menanyakan weton kedua calon. Isi dua tanggal lahir, lalu kami bacakan pertemuan kalian lewat tujuh hitungan kitab.</p>
        </div>
        <svg class="jd-tokoh" viewBox="0 0 240 270" aria-hidden="true">
            <path fill="#d9af56" opacity=".16" d="M12 270V128a108 108 0 0 1 216 0v142Z"/><path fill="none" stroke="#f0cf83" stroke-opacity=".55" stroke-width="1.5" d="M22 270V128a98 98 0 0 1 196 0v142"/>
            <g fill="none" stroke="#d9af56" stroke-width="2"><path d="M120 76V24M108 78 92 34M132 78l16-44M98 84 68 54M142 84l30-30"/></g>
            <g fill="#f0cf83" stroke="#a67c2e" stroke-width="1"><?php foreach ([[120, 22], [91, 32], [149, 32], [66, 52], [174, 52]] as [$x, $y]): for ($i = 0; $i < 5; $i++): ?><circle cx="<?= round($x + 6 * sin($i * 2 * M_PI / 5), 1) ?>" cy="<?= round($y - 6 * cos($i * 2 * M_PI / 5), 1) ?>" r="4.4"/><?php endfor; ?><circle cx="<?= $x ?>" cy="<?= $y ?>" r="3" fill="#fffaf0"/><?php endforeach; ?></g>
            <path fill="#17110e" d="M74 120c-10-40 14-58 46-58s56 18 46 58c-2 22-10 34-18 40H92c-8-6-16-18-18-40Z"/>
            <path fill="#6f2430" stroke="#d9af56" stroke-width="2" d="M32 272c2-44 24-60 60-70l28 26 28-26c36 10 58 26 60 70Z"/>
            <path fill="#d9a176" d="M104 166h32v26c4 6 10 8 16 11l-32 37-32-37c6-3 12-5 16-11Z"/><path fill="#b97f54" opacity=".5" d="M104 176c10 9 22 9 32 0v7c-10 9-22 9-32 0Z"/>
            <path fill="none" stroke="#f0cf83" stroke-width="3.5" stroke-linejoin="round" d="m87 202 33 39 33-39M120 241v31"/>
            <path fill="none" stroke="#e3bd68" stroke-width="1.6" stroke-linecap="round" d="M60 246c8-4 11-10 10-17 7 5 7 14 1 21M180 246c-8-4-11-10-10-17-7 5-7 14-1 21"/>
            <path fill="#d9a176" d="M87 112c0-20 14-30 33-30s33 10 33 30v18c0 26-16 46-33 46s-33-20-33-46Z"/>
            <path fill="#17110e" stroke="#d9af56" stroke-width="1.4" stroke-linejoin="round" d="M85 130c-6-36 10-54 35-54s41 18 35 54c-3-8-5-13-7-20-3 5-6 6-9 1-2-3-4-5-7-6-2 9-8 14-12 14s-10-5-12-14c-3 1-5 3-7 6-3 5-6 4-9-1-2 7-4 12-7 20Z"/>
            <path fill="#e3bd68" d="M94 88c8-9 16-12 26-12s18 3 26 12l-5 3c-6-6-12-9-21-9s-15 3-21 9Z"/>
            <g fill="none" stroke="#4d2d18" stroke-linecap="round" stroke-width="2"><path d="M97 128c4-4 9-4 13-1M130 127c4-3 9-3 13 1"/><path d="M98 137c4 4 8 4 11 0M131 137c3 4 7 4 11 0M120 139c-1 5-3 8-1 10h2"/></g>
            <path fill="#a8323a" d="M110 158c4-3 7-3 10-1 3-2 6-2 10 1-5 7-15 7-20 0Z"/>
            <g fill="#f0cf83" stroke="#a67c2e" stroke-width=".8"><circle cx="85" cy="144" r="4"/><circle cx="85" cy="152" r="2.6"/><circle cx="155" cy="144" r="4"/><circle cx="155" cy="152" r="2.6"/><path d="M109 194c7 6 15 6 22 0l-11 17Z"/></g>
            <?= $melati([[164, 120], [168, 129], [170, 138], [171, 147], [171, 156], [170, 165], [168, 174], [166, 183], [164, 192], [162, 201], [161, 210], [160, 219], [160, 228]]) ?>
        </svg>
    </header>

    <form class="jd-form" id="isi-data" method="post" action="/cek-kecocokan-jodoh.php#hasil">
        <div class="jd-cincin" data-jumlah aria-hidden="true"><span>Neptu</span><strong>?</strong></div>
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
