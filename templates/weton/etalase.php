<?php
/** Etalase isi hasil lengkap cek weton: angka, dua belas bab yang masih tertutup, dan cuplikan. */
$bab = [
    ['dua', 'Benang merah', 'Sifat yang paling sering disebut kitab tentangmu'], ['kompas', 'Neptu dan arah', 'Arah mata angin kejayaanmu'],
    ['kalender', 'Tanggal Jawa', 'Hari, tanggal, dan windu kelahiranmu'], ['hati', 'Watak', 'Dibaca dari hari, pasaran, dan tanggal'],
    ['wuku', 'Wuku', 'Pekan yang menaungi kelahiranmu'], ['pohon', 'Perlambang hidup', 'Tiga lambang jalan hidupmu'],
    ['bintang', 'Perbintangan', 'Bintang penolong dan lawannya'], ['palu', 'Pekerjaan', 'Bidang yang sejalan dengan kelahiranmu'],
    ['padi', 'Rezeki', 'Nilai 1 sampai 9 tiap enam tahun'], ['gunung', 'Lintasan umur', 'Gambaran hidup tiap dua belas tahun'],
    ['jam', 'Kalender pribadi', 'Tanggal, jam, dan arah baikmu'], ['rumah', 'Jodoh', 'Neptu pasangan yang paling selaras'],
];
?>
<section class="jd-etalase" id="isi-hasil" aria-labelledby="etalase-title">
    <header>
        <h2 id="etalase-title">Yang akan terbuka <em>tentang dirimu</em></h2>
        <p>Satu tanggal lahir membuka dua belas bab, disusun khusus untuk wetonmu. Ini yang akan kamu baca.</p>
    </header>
    <dl class="jd-angka">
        <div><dt>bab tentang kelahiranmu</dt><dd>12</dd></div>
        <div><dt>kata, kurang lebih, untuk dibaca pelan-pelan</dt><dd>5.000</dd></div>
        <div><dt>weton Jawa, dan satu di antaranya milikmu</dt><dd>35</dd></div>
        <div><dt>bulan tanggal baik ke depan</dt><dd>3</dd></div>
    </dl>
    <div class="jd-bento">
        <article class="jd-b-hitungan cw-b-bab">
            <h3>Dua belas bab yang masih tertutup</h3>
            <p>Setiap bab memuat petikan Primbon, maknanya dengan bahasa sekarang, dan saran yang bisa kamu jalankan.</p>
            <ol><?php foreach ($bab as [$gambar, $nama, $isi]): ?><li><?= $ikon($gambar) ?><strong><?= $nama ?></strong><span><?= $isi ?></span></li><?php endforeach; ?></ol>
        </article>

        <article class="jd-b-simpul">
            <svg class="cw-benang" viewBox="0 0 240 130" fill="none" stroke-linecap="round" aria-hidden="true"><?php for ($i = 0; $i < 12; $i++): $y = 8 + $i * 10.4; ?><path stroke="<?= in_array($i, [2, 5, 9], true) ? '#f2d590' : 'rgba(242,213,144,.3)' ?>" stroke-width="<?= in_array($i, [2, 5, 9], true) ? 3 : 1.6 ?>" d="M6 <?= $y ?>C90 <?= $y ?> 110 65 176 65"/><?php endfor; ?><path stroke="#f2d590" stroke-width="6" d="M176 65h26"/><circle cx="216" cy="65" r="14" fill="#f2d590"/></svg>
            <h3>Benang merah wetonmu</h3>
            <p>Kami membaca sampai dua belas hitungan, lalu mencari sifat yang muncul berulang kali. Dari situ terlihat kekuatanmu dan hal yang perlu dijaga.</p>
        </article>

        <article class="jd-b-watak">
            <svg class="cw-wuku" viewBox="0 0 150 150" aria-hidden="true"><?php for ($i = 0; $i < 30; $i++): ?><circle cx="<?= round(75 + 64 * sin($i * M_PI / 15), 1) ?>" cy="<?= round(75 - 64 * cos($i * M_PI / 15), 1) ?>" r="<?= $i === 4 ? 7.5 : 4 ?>" fill="<?= $i === 4 ? '#f2d590' : 'rgba(242,213,144,.36)' ?>"/><?php endfor; ?><text x="75" y="91">30</text></svg>
            <h3>Wuku yang menaungimu</h3>
            <p>Setiap pekan Jawa punya nama dan pesannya sendiri. Kamu akan tahu watak wukumu dan kapan ia bertemu lagi dengan wetonmu.</p>
        </article>

        <article class="jd-b-rezeki">
            <h3>Musim rezeki setiap enam tahun</h3>
            <p>Kitab memberi nilai 1 sampai 9 untuk tiap masa. Kamu bisa melihat musimmu sekarang, musim berikutnya, dan puncaknya.</p>
            <div class="jd-cuplik cw-cuplik" aria-hidden="true"><?php foreach ([3, 5, 2, 6, 9, 4, 7, 8] as $x): ?><span><i style="--n:<?= $x ?>"></i></span><?php endforeach; ?></div>
            <small>Contoh tampilan</small>
        </article>

        <article class="jd-b-akad">
            <h3>Kalender pribadimu</h3>
            <p>Jadwal wetonan berikutnya, tanggal baik tiga bulan ke depan, serta jam dan arah yang baik pada hari wetonmu.</p>
            <div class="jd-undangan" aria-hidden="true"><small>Contoh</small><strong>Kamis Legi</strong><span>Wetonan setiap 35 hari</span></div>
        </article>

        <article class="jd-b-rawat">
            <h3>Nasihat yang bisa dijalankan</h3>
            <p>Bacaan tentang sifatmu ditutup dengan saran kecil dan ungkapan Jawa yang dulu dipakai orang tua untuk menasihati anaknya.</p>
            <blockquote>“Tuna satak, bathi sanak.” Rugi sedikit uang, untung mendapat saudara.</blockquote>
        </article>
    </div>
    <p class="jd-ajak"><?php if ($lahir === null): ?><a href="#isi-data">Isi tanggal lahir <span aria-hidden="true">↑</span></a><?php endif; ?><span>Mau menghitung berdua? <a class="cw-tautan" href="/cek-kecocokan-jodoh.php">Cek jodoh</a></span></p>
</section>

<section class="peta-weton" aria-labelledby="peta-judul">
    <div class="peta-teks">
        <h2 id="peta-judul">Tabel neptu 35 weton</h2>
        <p>Cari baris hari lahirmu, geser ke pasarannya, dan angka di pertemuannya adalah neptumu. Makin terang warnanya, makin besar neptunya. Ketuk angkanya untuk membaca cerita weton itu.</p>
        <p>Kotak kuning adalah weton hari ini, <?= $e($hariIni['weton']) ?>.</p>
    </div>
    <?php $wetonAktif = $hariIni['weton']; require __DIR__ . '/../tabel-weton.php'; ?>
</section>
