<?php
/** Isi halaman kalender. Variabel berasal dari kalender.php. */
$malam = (int) $sekarang->format('G') >= 18;
$besok = Kalender::hari($kini->modify('+1 day'), $kini);
$bulanKini = $awal->format('Y-m') === $kini->format('Y-m');
$pilihan = $bulanKini ? $h : $daftar[0];
$hijriahBulan = array_values(array_unique(array_filter(array_map(static fn(array $x): string => $x['hijriah'] ? $x['hijriah']['nama'] . ' ' . $x['hijriah']['tahun'] . ' H' : '', $daftar))));
$jawaBulan = array_values(array_unique(array_map(static fn(array $x): string => $x['jawa']['bulan'] . ' ' . $x['jawa']['tahun'], $daftar)));
$sebelum = $awal->modify('-1 month');
$sesudah = $awal->modify('+1 month');
$besarBulan = array_values(array_filter($daftar, static fn(array $x): bool => $x['besar'] !== []));
$merah = static fn(array $x): bool => $x['hari'] === 'Minggu' || in_array('libur', array_column($x['besar'], 'jenis'), true);
$namaBesar = static fn(array $b): string => $b['nama'] . ($b['tunggu'] ? ' (menunggu sidang isbat)' : '');
$jenis = ['libur' => 'Libur nasional', 'cuti' => 'Cuti bersama', 'islam' => 'Hari besar Islam', 'jawa' => 'Hari besar Jawa'];
$ringkas = static fn(array $x): string => json_encode(['weton' => $x['weton'], 'masehi' => $x['masehi'], 'hijriah' => $x['hijriah']['teks'] ?? 'Belum tersedia', 'jawa' => $x['jawaTeks'], 'wuku' => $x['jawa']['wuku'], 'neptu' => (string) $x['neptu'], 'link' => $x['link'], 'besar' => array_map($namaBesar, $x['besar'])], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$skb = HariBesar::SKB[(int) $awal->format('Y')] ?? null;
$pekan = array_map(static fn(int $i): array => Kalender::hari($kini->modify("+$i days"), $kini), range(0, 6));
$isbat = array_filter(array_map(static fn(int $b): ?array => ($x = Kalender::berikutnya($b, $kini)) ? $x + ['bulan' => $b] : null, KalenderHijriah::ISBAT));
usort($isbat, static fn(array $a, array $b): int => $a['tanggal'] <=> $b['tanggal']);
$daftarBesar = static function (array $baris, bool $denganTahun) use ($e, $namaBesar, $jenis): string {
    $html = '<ul class="kal-besar">';
    foreach ($baris as $x) foreach ($x['besar'] as $b) $html .= '<li class="' . $b['jenis'] . '"><span>' . $e(Kalender::tgl($x['tanggal'], $denganTahun)) . '<small>' . $e($x['weton']) . '</small></span><strong>' . $e($namaBesar($b)) . '<small>' . $jenis[$b['jenis']] . '</small></strong></li>';
    return $html . '</ul>';
};
?>
<?php if (!$halamanBulan): ?>
<section class="kal-kini" aria-labelledby="kal-judul">
    <div class="kal-sobek" aria-hidden="true"><p><?= $e($namaBulan) ?></p><strong<?= $merah($h) ? ' class="merah"' : '' ?>><?= $kini->format('j') ?></strong><span><?= $e($h['hari']) ?></span><em><?= $e($h['pasaran']) ?></em></div>
    <div class="kal-jawab">
        <h1 id="kal-judul">Hari ini <span><?= $e($h['weton']) ?></span></h1>
        <p class="kal-kalimat"><?= $e($h['hari'] . ', ' . $h['masehi']) ?>, jatuh pada pasaran <?= $e($h['pasaran']) ?><?= $h['hijriah'] ? ' dan bertepatan dengan ' . $e($h['hijriah']['teks']) . ' menurut kalender Kementerian Agama' : '' ?>. Dalam kalender Jawa, hari ini tanggal <?= $e($h['jawaTeks']) ?>.<?php foreach ($h['besar'] as $b): ?> Hari ini juga <?= $e($b['jenis'] === 'cuti' ? lcfirst($b['nama']) : $b['nama']) ?>.<?php endforeach; ?></p>
        <dl class="kal-tiga">
            <div><dt>Masehi</dt><dd><?= $e($h['masehi']) ?></dd></div>
            <div><dt>Hijriah</dt><dd><?= $e($h['hijriah']['teks'] ?? 'Belum tersedia') ?></dd></div>
            <div><dt>Jawa</dt><dd><?= $e($h['jawaTeks']) ?></dd></div>
        </dl>
        <p class="kal-malam"><?= $malam ? 'Matahari sudah terbenam. Menurut hitungan Jawa dan Hijriah, malam ini sudah masuk ' : 'Setelah magrib, hitungan Jawa dan Hijriah masuk ' ?><strong><?= $e($besok['weton'] . ($besok['hijriah'] ? ', ' . $besok['hijriah']['teks'] : '')) ?></strong>.</p>
    </div>
</section>
<?php endif; ?>

<section class="weton-detail news-page kal-bulan" aria-labelledby="bulan-judul">
    <?php if ($halamanBulan): ?><nav class="birth-breadcrumb" aria-label="Jejak halaman"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/kalender/">Kalender</a><span aria-hidden="true">/</span><span><?= $e($namaBulan) ?></span></nav><?php endif; ?>
    <header class="kal-kepala">
        <div>
            <?php $tag = $halamanBulan ? 'h1' : 'h2'; ?><<?= $tag ?> id="bulan-judul">Kalender <?= $e($namaBulan) ?></<?= $tag ?>>
            <p><?= $e(implode(' dan ', $hijriahBulan)) ?> · <?= $e(implode(' dan ', $jawaBulan)) ?></p>
        </div>
        <nav aria-label="Pindah bulan"><?php if (Kalender::tersedia($sebelum)): ?><a href="<?= Kalender::path($sebelum) ?>" rel="prev"><span aria-hidden="true">←</span> <?= $e(BirthArticle::BULAN[(int) $sebelum->format('n')]) ?></a><?php endif; ?><?php if ($halamanBulan): ?><a href="/kalender/">Hari ini</a><?php endif; ?><?php if (Kalender::tersedia($sesudah)): ?><a href="<?= Kalender::path($sesudah) ?>" rel="next"><?= $e(BirthArticle::BULAN[(int) $sesudah->format('n')]) ?> <span aria-hidden="true">→</span></a><?php endif; ?></nav>
    </header>
    <div class="kal-isi">
        <div>
            <table class="kal-tabel">
                <caption class="sr-only">Kalender <?= $e($namaBulan) ?>: tanggal Masehi, pasaran, tanggal Hijriah, dan tanggal Jawa</caption>
                <thead><tr><?php foreach (['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $nama): ?><th scope="col"><abbr title="<?= $nama ?>"><?= $nama ?></abbr></th><?php endforeach; ?></tr></thead>
                <tbody><tr><?php $kolom = (int) $awal->format('w'); if ($kolom): ?><td colspan="<?= $kolom ?>"></td><?php endif; ?><?php foreach ($daftar as $x): if ($kolom === 7): $kolom = 0; ?></tr><tr><?php endif; $kolom++; $ini = $x['tanggal'] == $kini; ?>
                    <td><button type="button" class="kal-hari<?= $merah($x) ? ' merah' : '' ?><?= $ini ? ' kini' : '' ?><?= $x['besar'] ? ' tanda' : '' ?>" aria-pressed="<?= $x['tanggal'] == $pilihan['tanggal'] ? 'true' : 'false' ?>"<?= $ini ? ' aria-current="date"' : '' ?> aria-label="<?= $e($x['weton'] . ', ' . $x['masehi'] . ($x['hijriah'] ? ', ' . $x['hijriah']['teks'] : '') . ', ' . $x['jawaTeks']) ?>" data-hari="<?= $e($ringkas($x)) ?>"><b><?= $x['tanggal']->format('j') ?></b><span><?= $e($x['pasaran']) ?></span><i class="hij"><?= $x['hijriah']['tanggal'] ?? '' ?></i><i class="jaw"><?= $x['jawa']['tanggal'] ?></i></button></td><?php endforeach; ?><?php if ($kolom < 7): ?><td colspan="<?= 7 - $kolom ?>"></td><?php endif; ?></tr></tbody>
            </table>
            <p class="kal-legenda"><span class="hij">Hijriah, versi Kementerian Agama</span><span class="jaw">Jawa</span></p>
            <p class="kal-ganti"><?php $ganti = []; foreach ($daftar as $x) { if (($x['hijriah']['tanggal'] ?? 0) === 1) $ganti[] = '1 ' . $x['hijriah']['nama'] . ' jatuh ' . $x['hari'] . ', ' . Kalender::tgl($x['tanggal'], false); if ($x['jawa']['tanggal'] === 1) $ganti[] = '1 ' . $x['jawa']['bulan'] . ' (Jawa) jatuh ' . $x['hari'] . ', ' . Kalender::tgl($x['tanggal'], false); } echo $e($ganti ? implode('. ', $ganti) . '.' : ''); ?></p>
            <?php if (($periksa = Kalender::pemeriksaan()) !== ''): ?><p class="kal-periksa"><?= $e($periksa) ?></p><?php endif; ?>

            <h3 class="kal-sub">Hari libur dan hari besar <?= $e(BirthArticle::BULAN[(int) $awal->format('n')]) ?></h3>
            <?= $besarBulan ? $daftarBesar($besarBulan, false) : '<p class="kal-kosong">Tidak ada libur nasional atau hari besar di bulan ini.</p>' ?>
        </div>
        <aside>
            <div class="kal-rinci" aria-live="polite">
                <h3 data-isi="weton"><?= $e($pilihan['weton']) ?></h3>
                <dl><div><dt>Masehi</dt><dd data-isi="masehi"><?= $e($pilihan['masehi']) ?></dd></div><div><dt>Hijriah</dt><dd data-isi="hijriah"><?= $e($pilihan['hijriah']['teks'] ?? 'Belum tersedia') ?></dd></div><div><dt>Jawa</dt><dd data-isi="jawa"><?= $e($pilihan['jawaTeks']) ?></dd></div><div><dt>Wuku</dt><dd data-isi="wuku"><?= $e($pilihan['jawa']['wuku']) ?></dd></div><div><dt>Neptu</dt><dd data-isi="neptu"><?= $pilihan['neptu'] ?></dd></div></dl>
                <ul><?php foreach ($pilihan['besar'] as $b): ?><li><?= $e($namaBesar($b)) ?></li><?php endforeach; ?></ul>
                <a href="<?= $pilihan['link'] ?>">Watak weton <?= $e($pilihan['weton']) ?></a>
            </div>
        </aside>
    </div>
</section>

<?php if ($halamanBulan): $jumlah = array_count_values(array_column($daftar, 'pasaran')); $artikelJawa = 'kalender-jawa-' . trim(basename(Kalender::path($awal)), '/'); ?>
<section class="weton-detail news-page kal-baca" aria-labelledby="tabel-judul">
    <h2 id="tabel-judul">Tanggal <?= $e($namaBulan) ?> satu per satu</h2>
    <p><?= $e($namaBulan) ?> dibuka hari <?= $e($daftar[0]['weton']) ?>, <?= $e($daftar[0]['hijriah']['teks']) ?>, dan ditutup hari <?= $e(end($daftar)['weton']) ?>, <?= $e(end($daftar)['hijriah']['teks']) ?>. <?= $e(Kalender::selisih($daftar[0])) ?></p>
    <div class="article-table kal-lengkap" tabindex="0"><table><thead><tr><th scope="col">Masehi</th><th scope="col">Hari dan pasaran</th><th scope="col">Hijriah</th><th scope="col">Jawa</th><th scope="col">Neptu</th></tr></thead><tbody><?php foreach ($daftar as $x): ?><tr<?= $merah($x) ? ' class="merah"' : '' ?>><td><?= $e(Kalender::tgl($x['tanggal'], false)) ?></td><td><a href="<?= $x['link'] ?>"><?= $e($x['weton']) ?></a></td><td><?= $e($x['hijriah']['tanggal'] . ' ' . $x['hijriah']['nama']) ?></td><td><?= $e($x['jawa']['tanggal'] . ' ' . $x['jawa']['bulan']) ?></td><td><?= $x['neptu'] ?></td></tr><?php endforeach; ?></tbody></table></div>
    <p>Tanggal Hijriah mengikuti kalender Kementerian Agama. Awal Ramadan, Syawal, dan Zulhijah menunggu sidang isbat, dan tabel ini menyesuaikan setelah hasilnya diumumkan.<?= $skb ? ' Libur nasional dan cuti bersama mengikuti SKB 3 Menteri ' . $e($skb['nomor']) . '.' : '' ?></p>
    <?php if (ArticleData::find($artikelJawa)): ?><p><a href="<?= ArticleData::path($artikelJawa) ?>">Baca cerita dan tradisi Jawa di bulan <?= $e($namaBulan) ?></a></p><?php endif; ?>
</section>
<?php else: ?>
<section class="weton-detail news-page kal-baca" aria-labelledby="pekan-judul">
    <h2 id="pekan-judul">Tujuh hari ke depan, lengkap dengan pasarannya</h2>
    <div class="article-table kal-lengkap" tabindex="0"><table><thead><tr><th scope="col">Masehi</th><th scope="col">Hari dan pasaran</th><th scope="col">Hijriah</th><th scope="col">Jawa</th><th scope="col">Neptu</th></tr></thead><tbody><?php foreach ($pekan as $i => $x): ?><tr<?= $merah($x) ? ' class="merah"' : '' ?>><td><?= $e(Kalender::tgl($x['tanggal'])) ?></td><td><a href="<?= $x['link'] ?>"><?= $e($x['weton']) ?></a><?= $i === 0 ? ', hari ini' : '' ?></td><td><?= $e($x['hijriah']['teks'] ?? '-') ?></td><td><?= $e($x['jawaTeks']) ?></td><td><?= $x['neptu'] ?></td></tr><?php endforeach; ?></tbody></table></div>

    <div class="kal-dua">
        <div>
            <h2>Libur dan hari besar terdekat</h2>
            <?= $daftarBesar(Kalender::mendatang($kini, 6), true) ?>
        </div>
        <?php if ($isbat): ?><div>
            <h2>Tanggal yang diputuskan sidang isbat</h2>
            <ul class="kal-isbat"><?php foreach ($isbat as $x): ?><li><span>1 <?= $e(KalenderHijriah::BULAN[$x['bulan']] . ' ' . $x['tahun'] . ' H') ?></span><strong><?= $e(BirthArticle::neptu($x['tanggal'])['weton'] . ', ' . Kalender::tgl($x['tanggal'])) ?></strong><?php if ($x['status'] === 'isbat'): ?><small class="sudah">Sudah ditetapkan pemerintah<?php if ($x['url']): ?>, <a href="<?= $e($x['url']) ?>" rel="noopener">baca pengumumannya</a><?php endif; ?></small><?php else: ?><small>Perkiraan kalender Kemenag, menunggu sidang isbat</small><?php endif; ?></li><?php endforeach; ?></ul>
        </div><?php endif; ?>
    </div>
</section>

<article class="weton-detail news-page kal-narasi">
<div class="kal-baca">
    <h2>Satu dinding, tiga penanggalan</h2>
    <p>Coba ingat kalender yang dulu tergantung di ruang tamu rumah simbah. Angka besarnya tanggal Masehi, dipakai untuk urusan sekolah dan kantor. Di pojoknya ada angka Arab kecil, dilirik orang ketika bulan puasa mendekat. Lalu di bawah angka besar itu tertulis Legi, Pahing, Pon, Wage, atau Kliwon, dan bagian inilah yang dicari simbah lebih dulu sebelum menentukan hari hajatan.</p>
    <p>Halaman ini menyatukan ketiganya. Hari ini, misalnya, orang kantor menyebutnya <?= $e($h['masehi']) ?>.<?php if ($h['hijriah']): ?> Takmir masjid mencatatnya sebagai <?= $e($h['hijriah']['teks']) ?>.<?php endif; ?> Sesepuh di kampung cukup berkata <?= $e($h['weton']) ?>, dan tetangganya langsung paham hari yang dimaksud.</p>

    <h2>Kenapa orang Jawa tidak cukup menyebut Minggu saja</h2>
    <p>Minggu datang setiap tujuh hari. Pasaran berputar setiap lima hari. Ketika dua putaran itu berjalan bersama, pasangan yang sama baru bertemu lagi setelah 35 hari, dan orang Jawa menamai putaran ini selapan. Karena itu Minggu Kliwon hanya datang satu kali dalam selapan, sedangkan Minggu pekan depan sudah berganti pasaran.</p>
    <p>Pasaran lahir dari kehidupan pasar. Konon, pedagang di desa bergiliran membuka lapak menurut lima hari itu, dan jejaknya masih tertinggal pada nama tempat seperti Pasar Kliwon di Solo atau Pasar Legi di Kotagede dan Ponorogo. Dari urusan dagang, pasaran masuk ke urusan keluarga: hari lahir bayi, selamatan 35 hari, sampai pilihan hari mantu. Kalau kamu ingin tahu pasangan hari dan pasaran saat lahir, <a href="<?= ArticleData::path('cara-menghitung-weton-kelahiran') ?>">begini cara menghitung wetonmu</a>.</p>

    <h2>Tanggal Hijriah di sini ikut siapa?</h2>
    <p>Kami mengikuti pemerintah. Kementerian Agama menerbitkan Kalender Hijriah Indonesia setiap tahun dengan kriteria MABIMS, kesepakatan empat negara: Brunei, Indonesia, Malaysia, dan Singapura. Bulan baru dimulai kalau saat matahari terbenam hilal sudah setinggi 3 derajat atau lebih, dengan jarak sudut dari matahari minimal 6,4 derajat.</p>
    <p>Tiga bulan mendapat perlakuan khusus, yaitu Ramadan, Syawal, dan Zulhijah. Menjelang ketiganya, pemerintah menggelar sidang isbat: laporan petugas yang mengamati hilal dari berbagai daerah dicocokkan dengan hitungan, baru tanggalnya diumumkan. Sebelum sidang, tanggal di kalender masih perkiraan.</p>
    <blockquote class="article-quote"><strong>Penetapan tanggal 1 Ramadan 1448 Hijriah, Hari Raya Idulfitri 1448 Hijriah, dan Hari Raya Iduladha 1448 Hijriah ditetapkan dengan Keputusan Menteri Agama</strong><p>SKB 3 Menteri tentang Hari Libur Nasional dan Cuti Bersama Tahun 2027</p></blockquote>
    <p>Kalender ini memeriksa pengumuman Kementerian Agama secara berkala menjelang sidang isbat. Kalau hasil sidang berbeda dari perkiraan, tanggal 1 bulan itu ikut bergeser, begitu pula hari-hari sesudahnya. Untuk ibadah, tetap jadikan pengumuman resmi pemerintah sebagai pegangan terakhir.</p>

    <h2>Kenapa tanggal Jawa dan Hijriah kadang selisih sehari</h2>
    <p>Keduanya bersaudara. Pada 1633 Sultan Agung dari Mataram mengganti penanggalan Saka yang mengikuti matahari dengan penanggalan yang mengikuti bulan, sama seperti Hijriah. Angka tahunnya tetap meneruskan tahun Saka, sehingga tahun Jawa sekarang <?= $h['jawa']['tahun'] ?> sementara tahun Hijriah <?= $h['hijriah']['tahun'] ?? '' ?>. Nama bulannya pun berdekatan: Muharam disebut <a href="<?= ArticleData::path('bulan-sura') ?>">Sura</a>, Syakban disebut Ruwah, dan Ramadan disebut <a href="<?= ArticleData::path('bulan-pasa') ?>">Pasa</a>.</p>
    <p>Cara menentukan tanggalnya yang berbeda. Kalender Jawa memakai hitungan tetap: panjang bulan sudah diatur untuk <a href="<?= ArticleData::path('windu-dan-tahun-jawa') ?>">satu windu, delapan tahun penuh</a>. Kalender Hijriah pemerintah melihat posisi hilal setiap bulan. <?= $e(Kalender::selisih($h)) ?></p>

    <h2>Hari berganti saat magrib</h2>
    <p>Jam di ponsel mengganti tanggal pada tengah malam. Kalender Jawa dan Hijriah menggantinya ketika matahari terbenam. Itulah sebabnya salat tarawih pertama dikerjakan pada malam sebelum hari puasa pertama, dan orang Jawa menyebut malam Jumat untuk Kamis malam. Bayi yang lahir selepas magrib pada hari <?= $e($h['weton']) ?> dicatat dengan weton <?= $e($besok['weton']) ?>.</p>

    <p class="kal-sumber">Sumber: Kalender Hijriah Indonesia terbitan <a href="https://kemenag.go.id/" rel="noopener">Kementerian Agama</a>, tabel tanggal <a href="https://mabims.dev/" rel="noopener">MABIMS.dev</a> yang disusun dari data publik Kemenag, dan <a href="https://www.setneg.go.id/baca/index/inilah_skb_3_menteri_libur_nasional_dan_cuti_bersama_2027/" rel="noopener">SKB 3 Menteri di laman Sekretariat Negara</a>. Tanggal Jawa dihitung dengan kurup Asapon yang berlaku sejak 24 Maret 1936.</p>
</div>
<aside aria-labelledby="tanya">
    <h2 id="tanya">Yang sering ditanyakan tentang hari ini</h2>
    <div class="article-faq"><?php foreach ($tanya as $q => $a): ?><details open><summary><?= $e($q) ?></summary><p><?= $e($a) ?></p></details><?php endforeach; ?></div>
</aside>
</article>
<?php endif; ?>

<section class="weton-detail news-page kal-pilih" aria-labelledby="pilih-judul">
    <h2 id="pilih-judul">Buka bulan lain</h2>
    <?php $perTahun = []; foreach (Kalender::semuaBulan() as $b) $perTahun[$b->format('Y')][] = $b; foreach ($perTahun as $tahun => $isiTahun): ?>
    <div><h3><?= $tahun ?></h3><p><?php foreach ($isiTahun as $b): ?><a href="<?= Kalender::path($b) ?>"<?= $halamanBulan && $b == $awal ? ' aria-current="page"' : '' ?>><?= $e(BirthArticle::BULAN[(int) $b->format('n')]) ?><span class="sr-only"> <?= $tahun ?></span></a><?php endforeach; ?></p></div>
    <?php endforeach; ?>
</section>
