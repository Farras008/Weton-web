<?php
/** Alat tampilan semua halaman artikel: gambar tiap artikel, panel pembuka, isi berbagian, dan ajakan. Gayanya di assets/css/artikel.css. */
require __DIR__ . '/hasil/alat.php';

$gambarHari = ['Minggu' => 'matahari', 'Senin' => 'bulan', 'Selasa' => 'api', 'Rabu' => 'gunung', 'Kamis' => 'petir', 'Jumat' => 'bintang', 'Sabtu' => 'air'];
$ikonTopik = static function (string $ikonTema): string {
    ob_start();
    require __DIR__ . '/ikon-tema.php';
    return trim((string) ob_get_clean());
};

/** Gambar yang paling dekat dengan alamat artikel; artikel neptu dan kalender memakai angkanya. */
$gambarArtikel = static function (string $slug, string $tema) use ($ikon, $ikonTopik): string {
    if (preg_match('/^neptu-(\d+)$/', $slug, $m)) return '<b class="ar-angka">' . $m[1] . '</b>';
    if (preg_match('/^kalender-jawa-([a-z]{3})[a-z]*-(\d{4})$/', $slug, $m)) return '<b class="ar-angka ar-angka-bulan">' . ucfirst($m[1]) . '<i>' . $m[2] . '</i></b>';
    if (str_starts_with($slug, 'wuku-')) return '<b class="ar-angka ar-angka-wuku"><i>Wuku</i>' . array_search($slug, array_keys(ArticleData::tema('wuku')), true) . '</b>';
    foreach ([
        'minggu' => 'matahari', 'senin' => 'bulan', 'hari-selasa|api' => 'api', 'rabu' => 'gunung', 'kamis|petir|hujan|cuaca' => 'petir', 'jumat' => 'bintang', 'hari-sabtu|air-banjir|siraman|sumur' => 'air',
        'legi' => 'tunas', 'pahing' => 'api', 'pon$' => 'koin', 'wage' => 'pohon', 'kliwon' => 'bintang',
        'rumah|pintu|tarub' => 'rumah', 'mata$|wajah|melihat' => 'mata', 'berdebar|menikah|midodareni|kekasih' => 'hati', 'telinga|bersin|bibir|menangis' => 'bicara', 'makan|sajen|hidangan|nyadran|selamatan' => 'padi',
        'pakaian|bunga|ari-ari|bercocok|tanah' => 'tunas', 'kendaraan|perjalanan|arah|kedatangan' => 'kompas', 'peningset|kacar|rezeki' => 'koin', 'nama-bayi|cara-' => 'bicara', 'gerhana' => 'bulan', 'windu|taliwangke|samparwangke' => 'jam', 'mangsa' => 'angin',
        'bulan-(sura|sapar)' => 'bulan', 'bulan-(mulud|bakda)' => 'lampu', 'bulan-(rejeb|ruwah)' => 'bintang', 'bulan-pasa' => 'matahari', 'bulan-sawal' => 'dua', 'bulan-besar' => 'gunung',
    ] as $pola => $nama) if ($tema !== 'hewan' && preg_match("~(?:^|-)(?:$pola)~", $slug)) return $ikon($nama);
    return $ikonTopik($tema);
};

/** Lingkaran emas 35 titik (jumlah weton) dengan gambar di tengahnya. */
$lingkar = static function (string $isi): string {
    $titik = '';
    for ($i = 0; $i < 35; $i++) $titik .= '<circle cx="' . round(150 + 141 * sin($i * 2 * M_PI / 35), 1) . '" cy="' . round(150 - 141 * cos($i * 2 * M_PI / 35), 1) . '" r="' . ($i % 5 ? 2 : 3.6) . '"/>';
    return '<div class="ar-lingkar" aria-hidden="true"><svg viewBox="0 0 300 300"><g fill="currentColor">' . $titik . '</g><circle class="ar-lingkar-luar" cx="150" cy="150" r="124"/><circle class="ar-lingkar-dalam" cx="150" cy="150" r="104"/></svg><div>' . $isi . '</div></div>';
};

/** @param list<array{0: string, 1: string}> $jejak nama dan alamat di atas halaman ini */
$muka = static function (array $jejak, string $atas, string $judul, string $pembuka, string $ket, string $gambar) use ($e): void { ?>
    <header class="ar-muka">
        <nav class="ar-jejak" aria-label="Lokasi halaman"><?php foreach (array_merge([['Home', '/']], $jejak) as $i => [$nama, $alamat]): ?><?= $i ? ' <span aria-hidden="true">/</span> ' : '' ?><a href="<?= $e($alamat) ?>"><?= $e($nama) ?></a><?php endforeach; ?></nav>
        <div class="ar-muka-isi">
            <div><p class="ar-kategori"><?= $e($atas) ?></p><h1><?= $e($judul) ?></h1><p class="ar-pembuka"><?= $pembuka ?></p><?php if ($ket !== ''): ?><p class="ar-ket"><?= $e($ket) ?></p><?php endif; ?></div>
            <?= $gambar ?>
        </div>
    </header>
<?php };

/** Gambar kecil untuk bagian pendek, dipilih dari kata di judulnya; kalau tidak ada yang cocok, memakai ikon topiknya. */
$gambarBagian = static function (string $judul, string $tema) use ($ikon, $ikonTopik): array {
    foreach (['(?:perlu |yang )?dijaga|hati-hati|pantang|dihindari|jangan|larangan|sulit|waspada|bahaya|keamanan|kelemahan' => 'awas', 'jodoh|pernikahan|menikah|pasangan|cinta|hubungan|sayang|kekasih|asmara' => 'hati', 'pengantin|dua|suami|istri|berbeda' => 'dua', 'rezeki|uang|harta|pemurah|hemat|dagang|biaya' => 'koin', 'kerja|usaha|pekerjaan|bekerja' => 'palu', 'rumah|tanah|tetangga|pintu|tamu' => 'rumah', 'anak|bayi|keluarga|orang tua|ibu' => 'tunas', 'air|laut|hujan|sumur|mandi' => 'air', 'pohon|bunga|akar|kayu|daun' => 'pohon', 'mata|melihat|terlihat|wajah' => 'mata', 'makan|makanan|dawet|jenang|bubur|nasi|sajen|beras|padi|tumpeng' => 'padi', 'panas|api|marah' => 'api', 'gunung' => 'gunung', 'raja|kedudukan|kehormatan|berpengaruh|keraton|pangkat' => 'mahkota', 'waktu|jam|malam|pukul|usia' => 'jam', 'hari|tanggal|bulan|jadwal|kalender|tahun' => 'kalender', 'watak|sifat|hati|rasa' => 'hati', 'bicara|kata|nama|cerita|kisah|contoh|bibir|suara|doa' => 'bicara', 'arah|jalan|perjalanan' => 'kompas', 'kenapa|mengapa|apa|apakah|bagaimana|cara|siapa|makna|arti' => 'lampu'] as $pola => $nama) if (preg_match("~\\b(?:$pola)(?:nya)?\\b~u", mb_strtolower($judul))) return [$ikon($nama), $nama === 'awas'];
    return [$ikonTopik($tema), false];
};

/** Bagian pendek tampil sebagai kartu dan tidak masuk daftar isi. Dua bagian pertama dan langkah berurutan selalu utuh. */
$bagianPendek = static fn(array $bagian, int $i): bool => $i > 1 && isset($bagian[$i]) && !str_starts_with($bagian[$i][0], 'Langkah ') && ArticleData::ringkas($bagian[$i][1]);

/**
 * Isi artikel. Bagian pendek yang berurutan dikumpulkan menjadi kartu dua sisi; bagian lain mengalir seperti biasa.
 * @param list<array{0: string, 1: array}> $bagian
 * @param string $tema ikon topik untuk kartu yang judulnya tidak punya gambar sendiri
 */
$isiArtikel = static function (array $bagian, string $tema = 'hari') use ($e, $gambarBagian, $bagianPendek): void {
    $pendek = static fn(int $i): bool => $bagianPendek($bagian, $i);
    foreach ($bagian as $i => [$judul, $blok]) {
        $isi = implode('', array_map([ArticleData::class, 'render'], $blok));
        if (!$pendek($i)) {
            echo '<section class="ar-bagian" id="bagian-', $i + 1, '"><h2>', $e($judul), '</h2>', $isi, '</section>';
            continue;
        }
        if (!$pendek($i - 1)) echo '<div class="ar-kartu">';
        [$gambar, $awas] = $gambarBagian($judul, $tema);
        echo '<section class="ar-sisi', $awas ? ' ar-awas' : '', '" id="bagian-', $i + 1, '"><header>', $gambar, '<h3>', $e($judul), '</h3></header><div>', $isi, '</div></section>';
        if (!$pendek($i + 1)) echo '</div>';
    }
};

/** Ajakan penutup; artikel yang dekat dengan pernikahan mendahulukan cek jodoh. */
$ajakan = static function (bool $jodoh = false, string $judul = '', string $isi = ''): void {
    $tombol = ['<a class="ar-tombol" href="/cek-weton.php">Cek Weton</a>', '<a class="ar-tombol" href="/cek-kecocokan-jodoh.php">Cek Jodoh</a>'];
    if ($jodoh) $tombol = array_reverse($tombol); ?>
    <section class="ar-ajakan"><div><h2><?= $judul ?: ($jodoh ? 'Bagaimana pertemuan weton kalian?' : 'Ingin tahu wetonmu?') ?></h2><p><?= $isi ?: ($jodoh ? 'Masukkan dua tanggal lahir untuk melihat weton dan jumlah neptu kalian. Bagian ini gratis.' : 'Masukkan tanggal lahir untuk melihat hari, pasaran, dan neptumu. Bagian ini gratis.') ?></p><p class="ar-ajakan-tombol"><?= implode('', $tombol) ?></p></div><div class="ar-koin" aria-hidden="true"><span>Neptu</span><strong>?</strong></div></section>
<?php };
