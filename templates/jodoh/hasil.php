<?php
/** Hasil lengkap kecocokan jodoh. Memakai $baca dari BacaanJodoh serta $temu, $kartu, $daftar, dan $ikon. */
$h = $baca['hitungan']; $s = $baca['simpulan']; $n = $baca['nilai']; $r = $baca['rezeki']; $k = $baca['nikah']; $wt = $baca['watak'];
$pihak = ['pria' => 'Pihak pria', 'wanita' => 'Pihak wanita'];
$kelasNilai = ['bd-jaga', 'bd-campuran', ''];
$tandaNilai = ['jaga', 'campur', 'baik'];
$gambar = static fn(array $x): string => match (true) {
    $x['no'] === 15 => ['hati', 'dua', 'hati'][$x['nilai']],
    $x['no'] === 17 => 'dua',
    default => ['Gonto' => 'jam', 'Gembili' => 'tunas', 'Punggel' => 'pohon', 'Wasesa Segara' => 'air', 'Tunggak Semi' => 'tunas', 'Satriya Wibawa' => 'mahkota', 'Sumur Sinaba' => 'lampu', 'Satriya Wirang' => 'keris', 'Bumi Kapetak' => 'gunung', 'Lebu Katiup Angin' => 'angin', 'Sri' => 'padi', 'Dana' => 'koin', 'Lungguh' => 'rumah', 'Wali' => 'pohon', 'Penghulu' => 'bicara', 'Pengantin' => 'hati', 'Begja' => 'bintang', 'Lara' => 'petir', 'Pati' => 'awas'][$x['nama']],
};
$nomor = array_column($h, 'no');
$bab = ['kesimpulan' => ['bintang', 'Kesimpulan'], 'hitungan' => ['kompas', 'Hitungan kitab'], 'watak' => ['hati', 'Watak berdua'], 'rezeki' => ['padi', 'Rezeki berdua'], 'akad' => ['kalender', 'Hari akad'], 'merawat' => ['rumah', 'Merawat rumah']];
if ($r === null) unset($bab['rezeki']);
require __DIR__ . '/../tokoh.php';
?>
<section class="weton-detail service-result-complete jd-hasil hw hw-jodoh" id="hasil" tabindex="-1" aria-labelledby="hasil-judul">
    <header class="jd-panggung hw-pasangan">
        <?php $tokoh('pria'); ?>
        <div class="jd-judul"><p>Hasil lengkap cek jodoh</p><h1 id="hasil-judul"><?= $e($baca['pria']['neptu']['weton']) ?> <em>dan <?= $e($baca['wanita']['neptu']['weton']) ?></em></h1></div>
        <?php $tokoh('wanita'); ?>
    </header>
    <?php $temu($baca); ?>

    <nav class="hw-isi" aria-label="Isi pembacaan"><p><?= count($bab) === 6 ? 'Enam' : 'Lima' ?> bab tentang kalian</p><ol><?php foreach (array_keys($bab) as $i => $id): ?><li><a href="#<?= $id ?>"><?= $ikon($bab[$id][0]) ?><b><?= $i + 1 ?></b><?= $bab[$id][1] ?></a></li><?php endforeach; ?></ol></nav>

    <section class="bd-bab bd-benang" id="kesimpulan" aria-labelledby="kesimpulan-title">
        <div class="jd-simpulan">
            <div class="jd-busur"><?php $warna = [2 => '#f2d590', 1 => '#a08a55', 0 => 'rgba(242,213,144,.2)']; $urutNilai = array_column($h, 'nilai'); rsort($urutNilai); ?>
                <svg viewBox="0 0 200 112" fill="none" stroke-width="15" aria-hidden="true"><?php foreach ($urutNilai as $i => $nilai): [$a, $b] = [M_PI * (1 - ($i + .07) / $s['banyak']), M_PI * (1 - ($i + .93) / $s['banyak'])]; ?><path stroke="<?= $warna[$nilai] ?>" d="<?= sprintf('M%.1f %.1fA88 88 0 0 1 %.1f %.1f', 100 + 88 * cos($a), 102 - 88 * sin($a), 100 + 88 * cos($b), 102 - 88 * sin($b)) ?>"/><?php endforeach; ?></svg>
                <p><strong><?= $n[2] ?></strong> dari <?= $s['banyak'] ?> hitungan menilai baik</p>
            </div>
            <div>
                <h3 id="kesimpulan-title"><?= $e($s['judul']) ?></h3>
                <p><?= $e($s['teks']) ?></p>
                <p>Hitungan kitab sering berlainan karena tiap cara berasal dari kebiasaan yang berbeda. Orang tua dulu mempertimbangkan semuanya, lalu memutuskan bersama keluarga.</p>
            </div>
        </div>
        <ol class="jd-papan jd-papan-<?= count($h) ?>"><?php foreach ($h as $x): ?><li class="jd-<?= $tandaNilai[$x['nilai']] ?>"><a href="#no-<?= $x['no'] ?>"><small><?= $e($x['cara']) ?></small><strong><?= $e($x['nama']) ?></strong><span><?= BacaanJodoh::NAMA_NILAI[$x['nilai']] ?></span></a></li><?php endforeach; ?></ol>
    </section>

    <section class="bd-bab" id="hitungan" aria-labelledby="hitungan-title">
        <p class="eyebrow">Primbon Jawa No. <?= $e(BacaanDalam::gabung(array_map('strval', $nomor))) ?></p>
        <h3 id="hitungan-title">Kata kitab tentang kalian</h3>
        <p class="bd-awal">Setiap kartu menjawab satu pertanyaan tentang kalian. Caranya hampir selalu sama: neptu berdua dijumlahkan, dibagi dengan angka tertentu, lalu sisanya dicari artinya dalam kitab. Panel hijau berarti baik. Panel cokelat berarti kitab memberi peringatan, dan di sana kami tuliskan juga cara menjaganya.</p>
        <?php foreach ($h as $x) {
            $isi = [];
            if ($x['petikan'] !== null) $isi[] = ['petikan', 'Petikan Primbon', $x['petikan']];
            $isi[] = ['Makna untuk kalian', $x['makna']];
            if (isset($x['contoh'])) $isi[] = ['Gambaran sehari-hari', $x['contoh']];
            if ($x['saran'] !== null) $isi[] = ['Yang bisa dilakukan', $x['saran']];
            if (($x['penolak'] ?? null) !== null) $isi[] = ['Penolak menurut kitab', $x['penolak']];
            if ($x['hitung'] !== null) $isi[] = ['Cara menghitung', $x['hitung']];
            echo '<div class="jd-jangkar" id="no-', $x['no'], '">';
            $kartu($gambar($x), $x['cara'], $x['nama'], $x['arti'], $isi, $kelasNilai[$x['nilai']], '<span class="bd-lencana">No. ' . $x['no'] . ', ' . lcfirst(BacaanJodoh::NAMA_NILAI[$x['nilai']]) . '</span>');
            echo '</div>';
        } ?>
        <?php if (!in_array(22, $nomor, true)): ?><p class="jd-catatan">Gambaran rumah tangga (No. 22) tidak kami tampilkan. Jumlah neptu <?= $baca['jumlah'] ?> habis dibagi sepuluh, dan kitab tidak memberi hasil untuk keadaan itu.</p><?php endif; ?>
        <?php if (!in_array(24, $nomor, true)): ?><p class="jd-catatan">Kemantapan pasangan dan keberuntungan berdua (No. 24 dan 25) tidak kami tampilkan, karena salah satu dari kalian lahir sebelum 24 Maret 1936, ketika kalender Jawa memakai kurup yang berbeda.</p><?php endif; ?>
    </section>

    <section class="bd-bab" id="watak" aria-labelledby="watak-title">
        <p class="eyebrow">Primbon Jawa No. 1, 97, dan 99</p>
        <h3 id="watak-title">Dua watak dalam satu rumah</h3>
        <?php foreach ($pihak as $peran => $sebutan) {
            $o = $baca[$peran]; $d = $o['dalam'];
            [$cara, $butuh] = BacaanJodohData::SAYANG_HARI[$o['hari']];
            // Hari atau pasaran yang sama cukup dijelaskan sekali.
            if ($peran === 'wanita' && $o['hari'] === $baca['pria']['hari']) [$cara, $butuh] = ['Hari lahirnya sama dengan pihak pria, jadi caranya menyayangi juga serupa. Kalian cepat saling mengerti, dan bisa sama-sama menunggu pihak lain mengalah lebih dulu.', 'Kebutuhannya pun mirip dengan pihak pria. Karena itu kalian perlu bergantian: hari ini satu yang ditopang, lain waktu giliran yang lain.'];
            $rumah = $peran === 'wanita' && $d['pasaran'] === $baca['pria']['dalam']['pasaran'] ? "Pasarannya juga {$d['pasaran']}. Kebiasaan yang disebut kitab untuk pihak pria berlaku pula di sini, sehingga sisi baik dan sisi sulitnya menjadi dua kali lebih terasa." : BacaanJodohData::SAYANG_PASARAN[$d['pasaran']];
            $isi = [['Cara menyayangi', $cara], ['Yang dibutuhkan', $butuh], ['Di dalam rumah', $rumah]];
            $kartu($gambarHari[$o['neptu']['hari']], $sebutan, $o['neptu']['weton'], 'Peredaran ' . lcfirst($d['lambangHari'][0]) . ', pasaran ' . $d['pasaran'], $isi);
        } ?>
        <h4 class="bd-sela">Ketika kalian bertemu</h4>
        <p class="bd-awal">Di bawah ini sifat baik yang paling sering disebut kitab untuk kalian. Yang di tengah dimiliki berdua, sedangkan yang di pinggir menjadi bekal masing-masing untuk saling melengkapi.</p>
        <div class="jd-paduan">
            <?php foreach (['pria' => ['Bekal pihak pria', 'Kekuatannya sudah masuk dalam milik kalian berdua.'], 'sama' => ['Milik kalian berdua', 'Belum ada yang sama persis. Kalian lebih banyak saling melengkapi.'], 'wanita' => ['Bekal pihak wanita', 'Kekuatannya sudah masuk dalam milik kalian berdua.']] as $k2 => [$judul, $kosong]): ?>
            <div class="jd-paduan-<?= $k2 ?>"><?= $k2 === 'sama' ? $ikon('dua') : '' ?><h5><?= $judul ?></h5><?php if ($wt['kuat'][$k2] !== []): ?><ul><?php foreach ($wt['kuat'][$k2] as $x): ?><li><?= $e($x) ?></li><?php endforeach; ?></ul><?php else: ?><p><?= $kosong ?></p><?php endif; ?></div>
            <?php endforeach; ?>
        </div>
        <div class="bd-dua">
            <?php
            $daftar('hati', 'Saat kalian saling menolong', '', $wt['tolong'] !== [] ? $wt['tolong'] : [['Ketika salah satu sedang berat', 'Tanyakan apa yang ia butuhkan: didengarkan, dibantu, atau ditemani saja.'], ['Ketika keduanya lelah', 'Tunda pembicaraan penting sampai besok. Makan dan tidur lebih dulu.']]);
            $rawan = [];
            foreach ($pihak as $peran => $sebutan) if (($sisa = array_diff($wt['rawan'][$peran], $wt['rawan']['sama'])) !== []) $rawan[] = [$sebutan, ucfirst(BacaanDalam::gabung(array_map('lcfirst', array_values($sisa)))) . '.'];
            if ($wt['rawan']['sama'] !== []) array_unshift($rawan, ['Kalian berdua', ucfirst(BacaanDalam::gabung(array_map('lcfirst', $wt['rawan']['sama']))) . '. Karena bisa muncul bersamaan, buat aturannya ketika suasana sedang baik.']);
            else $rawan[] = ['Kabar baiknya', 'Sisi rawan kalian berbeda. Ketika yang satu sedang lemah, yang lain biasanya masih bisa berpikir jernih.'];
            $daftar('awas', 'Sisi yang perlu dijaga', '', $rawan, '', 'bd-jaga');
            ?>
        </div>
    </section>

    <?php if ($r !== null): $jenis = array_values(array_unique(array_column($r['baris'], 'jenis'))); ?>
    <section class="bd-bab" id="rezeki" aria-labelledby="rezeki-title">
        <p class="eyebrow">Primbon Jawa No. 96, Pal Srigati</p>
        <h3 id="rezeki-title">Musim rezeki berdua</h3>
        <p class="bd-awal">Pal Srigati memberi nilai rezeki 1 sampai 9 untuk setiap enam tahun umur. Kami menyandingkan nilai kalian per tahun, supaya terlihat kapan kalian bisa melangkah besar dan kapan sebaiknya menyimpan. Nilainya dilihat menurut umur kalian pada akhir tahun.</p>
        <div class="jd-musim">
            <p class="jd-legenda"><span class="pria">Pihak pria</span><span class="wanita">Pihak wanita</span></p>
            <ol><?php foreach ($r['baris'] as $i => $b): ?><li<?= $i === 0 ? ' class="kini"' : '' ?>><p><?= $b['tahun'] ?><?php if ($i === 0): ?><small>Sekarang</small><?php endif; ?></p><div><?php foreach ($pihak as $peran => $sebutan): ?><span class="<?= $peran ?>" style="--n:<?= $b[$peran] ?>" title="<?= "$sebutan: {$b[$peran]} dari 9" ?>"><i></i><b><span class="jd-baca"><?= $sebutan ?> </span><?= $b[$peran] ?></b></span><?php endforeach; ?></div><strong><?= $e($b['nama']) ?></strong></li><?php endforeach; ?></ol>
        </div>
        <div class="bd-dua">
            <?php
            $daftar('koin', 'Yang paling perlu diingat', '', array_values(array_filter([
                ['Sekarang: ' . lcfirst($r['kini']['nama']), 'Nilai ' . $r['kini']['pria'] . ' dan ' . $r['kini']['wanita'] . ', berlaku ' . $r['kini']['tahun'] . '.'],
                count($r['baris']) > 1 ? ['Masa terbaik: ' . $r['terbaik']['tahun'], 'Nilai ' . $r['terbaik']['pria'] . ' dan ' . $r['terbaik']['wanita'] . '. Simpan rencana terbesar kalian untuk masa ini.'] : null,
                count($r['baris']) > 1 ? ['Masa paling sempit: ' . $r['tersempit']['tahun'], 'Nilai ' . $r['tersempit']['pria'] . ' dan ' . $r['tersempit']['wanita'] . '. Siapkan simpanan sebelum masa ini datang.'] : null,
            ])));
            $daftar('padi', 'Arti tiap musim', '', array_map(static fn(string $j): array => BacaanJodohData::REZEKI[$j], $jenis));
            ?>
        </div>
        <div class="bd-simpul"><p class="petikan-label">Arah mencari rezeki</p><p>Pihak pria dianjurkan ke <?= $e(BacaanDalam::gabung($baca['pria']['arah'])) ?>, sedangkan pihak wanita ke <?= $e(BacaanDalam::gabung($baca['wanita']['arah'])) ?>. <?= $baca['arahBersama'] !== [] ? 'Kalian bertemu di arah ' . $e(BacaanDalam::gabung($baca['arahBersama'])) . '. Arah itu bisa menjadi pilihan pertama ketika mencari rumah, tempat usaha, atau kota perantauan.' : 'Arah kalian berbeda, jadi pilih menurut kebutuhan yang paling mendesak. Orang dulu mengikuti arah pihak yang menjadi pencari nafkah utama.' ?></p></div>
    </section>
    <?php endif; ?>

    <section class="bd-bab" id="akad" aria-labelledby="akad-title">
        <p class="eyebrow">Primbon Jawa, bab hari pernikahan dan jam akad</p>
        <h3 id="akad-title">Hari akad untuk kalian</h3>
        <?php if (!$k['cukupUmur']): ?>
        <p class="bd-awal">Salah satu dari kalian belum berusia <?= BacaanJodoh::USIA_NIKAH ?> tahun. Undang-undang di Indonesia menetapkan usia itu sebagai batas paling muda untuk menikah, jadi daftar tanggal akad belum kami tampilkan. Pakai waktu ini untuk saling mengenal, belajar, dan menabung.</p>
        <?php else: ?>
        <p class="bd-awal">Kami menelusuri setahun ke depan dan menyisihkan bulan, tanggal, serta hari yang dihindari kitab. Hari naas kalian berdua juga sudah dibuang. Yang tersisa hanya jatuh pada bulan Jumadilakhir, Rejeb, Ruwah, dan Besar. Kalau kalian sudah menikah, tanggal ini bisa dipakai untuk tasyakuran atau memperbarui janji.</p>
        <div class="bd-dua">
            <?php foreach ($k['bulan'] as $bulan => $tanggal): ?>
            <article class="bd-daftar jd-bulan"><header><?= $ikon('kalender') ?><h4><?= $e($bulan) ?></h4></header><ul><?php foreach ($tanggal as $t): ?><li><p><strong><?= $t['hari'] ?></strong><?= $e($t['bulanTahun']) ?></p><p><strong><?= $e($t['weton']) ?></strong>Akad <?= str_replace(' sampai ', '–', $t['slamet']) ?></p><span class="<?= $t['rahayu'] ? 'baik' : 'sedang' ?>"><?= $t['rahayu'] ? 'Terbaik' : 'Sedang' ?></span></li><?php endforeach; ?></ul></article>
            <?php endforeach; ?>
        </div>
        <h4 class="bd-sela">Memilih jam akad</h4>
        <p class="bd-awal">Jam di atas adalah saat Slamet, pilihan utama dalam kitab. Kalau jamnya sulit, ada saat Rejeki yang nilainya cukupan. Dulu priyayi memilih saat Slamet, sedangkan saudagar memilih saat Rejeki.</p>
        <ul class="jd-jam"><?php foreach (BacaanJodohData::JAM_AKAD as $pasaran => $jam): ?><li><h5><?= $pasaran ?></h5><p>Slamet<strong><?= str_replace(' sampai ', '–', $jam[0]) ?></strong></p><p>Rejeki<strong><?= str_replace(' sampai ', '–', $jam[1]) ?></strong></p></li><?php endforeach; ?></ul>
        <?php endif; ?>
        <h4 class="bd-sela">Hari naas yang dihindari</h4>
        <p class="bd-awal">Hari naas jatuh pada hari ketiga dihitung dari weton masing-masing. Orang dulu tidak menggelar hajatan pada hari ini, sedangkan pekerjaan biasa tetap berjalan.</p>
        <div class="bd-dua"><?php foreach ($pihak as $peran => $sebutan) $daftar('awas', $sebutan . ', ' . $k['naas'][$peran]['weton'], '', array_map(static fn(string $t): array => [$t, ''], $k['naas'][$peran]['tanggal']), '', 'bd-jaga'); ?></div>
    </section>

    <section class="bd-bab" id="merawat" aria-labelledby="merawat-title">
        <h3 id="merawat-title">Merawat rumah kalian</h3>
        <p class="bd-awal">Hitungan hanya memberi tahu apa yang perlu diperhatikan. Bagian berikut kami susun dari sisi rawan kalian berdua, supaya bisa langsung dipakai.</p>
        <?php $gambarSepakat = ['marah' => 'api', 'goyah' => 'angin', 'gengsi' => 'mahkota', 'loba' => 'koin', 'curiga' => 'mata', 'lupa' => 'jam', 'rintang' => 'gunung']; ?>
        <ul class="jd-sepakat"><?php foreach ($wt['sepakat'] as [$judul, $isi, $k2]): ?><li><?= $ikon($gambarSepakat[$k2]) ?><div><h4><?= $e($judul) ?></h4><p><?= $e($isi) ?></p></div></li><?php endforeach; ?></ul>
        <h4 class="bd-sela">Enam obrolan untuk berdua</h4>
        <p class="bd-awal">Pilih satu setiap malam. Jawab bergantian, dan dengarkan sampai selesai sebelum menanggapi.</p>
        <ol class="jd-obrolan"><?php foreach (BacaanJodohData::OBROLAN as [$judul, $isi]): ?><li><h5><?= $e($judul) ?></h5><p><?= $e($isi) ?></p></li><?php endforeach; ?></ol>
    </section>

    <section class="bd-bab bd-penutup" aria-labelledby="penutup-title">
        <h3 id="penutup-title">Cara membaca hasil ini</h3>
        <p>Teks berlabel Petikan Primbon diambil dari kitab, sedangkan penjelasan dan sarannya kami tulis dengan bahasa sekarang. Beberapa hasil dalam kitab memakai kata yang keras tentang kematian. Untuk hasil seperti itu, kami hanya menyampaikan pesannya.</p>
        <p>Primbon adalah warisan budaya untuk bercermin. Hitungan ini tidak menentukan umur, anak, kesehatan, atau panjangnya pernikahan kalian, dan tidak cukup untuk memutuskan menikah atau berpisah. Rasa aman, kejujuran, dan persetujuan kalian berdua selalu lebih penting.</p>
        <p><?= isset($pasanganLunas) ? 'Halaman ini terbuka selama sesi browser kalian masih aktif. ' : '' ?>Simpan dengan tangkapan layar atau cetak ke PDF kalau ingin membacanya lagi nanti.</p>
        <p class="jd-lagi"><a href="/cek-kecocokan-jodoh.php">Cek pasangan lain</a></p>
    </section>
</section>
