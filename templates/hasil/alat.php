<?php
/** Alat tampilan bab tambahan: pengaman teks, ikon garis, dan kartu dua sisi (panel hijau dan isi). */
$e = static fn($t): string => htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');

$ikon = static function (string $nama): string {
    $garis = [
        'matahari' => '<circle cx="24" cy="24" r="8"/><path d="M24 6v5M24 37v5M6 24h5M37 24h5M11 11l4 4M33 33l4 4M37 11l-4 4M15 33l-4 4"/>',
        'bulan' => '<path d="M33 31A16 16 0 1 1 25 8a13 13 0 0 0 8 23Z"/><path d="M36 10v6M33 13h6M40 22v4M38 24h4"/>',
        'api' => '<path d="M24 5c2 8 12 12 12 23a12 12 0 0 1-24 0c0-6 4-9 5-14 4 2 5 5 5 8 3-4 4-10 2-17Z"/><path d="M24 40a6 6 0 0 1-6-6c0-4 4-5 6-10 2 5 6 6 6 10a6 6 0 0 1-6 6Z"/>',
        'petir' => '<path d="M13 28h22a7 7 0 0 0 1-14 11 11 0 0 0-21-1 8 8 0 0 0-2 15Z"/><path d="M25 26l-5 8h7l-4 8"/>',
        'bintang' => '<path d="M24 5c2 12 7 17 19 19-12 2-17 7-19 19-2-12-7-17-19-19 12-2 17-7 19-19Z"/>',
        'air' => '<path d="M5 16c5-5 8-5 13 0s8 5 13 0 8-5 12 0M5 26c5-5 8-5 13 0s8 5 13 0 8-5 12 0M5 36c5-5 8-5 13 0s8 5 13 0 8-5 12 0"/>',
        'gunung' => '<path d="M3 40 18 12l9 16 5-8 13 20Z"/><path d="m13 21 5 4 4-5"/>',
        'tunas' => '<path d="M24 40V22M24 28c-9 0-13-5-13-12 8 0 13 4 13 12ZM24 24c0-9 5-14 13-15 0 9-4 15-13 15ZM12 40h24"/>',
        'pohon' => '<path d="M24 42V24M24 32l7-6M24 29l-6-5"/><path d="M15 32a9 9 0 0 1-3-17 12 12 0 0 1 24 0 9 9 0 0 1-3 17"/>',
        'lampu' => '<path d="M18 32c0-4-6-7-6-14a12 12 0 0 1 24 0c0 7-6 10-6 14ZM19 37h10M21 42h6"/>',
        'bicara' => '<path d="M8 9h32v22H23l-9 8v-8H8Z"/><path d="M16 17h16M16 23h10"/>',
        'hati' => '<path d="M24 40C10 30 6 24 6 17a9 9 0 0 1 18-2 9 9 0 0 1 18 2c0 7-4 13-18 23Z"/>',
        'dua' => '<circle cx="18" cy="26" r="11"/><circle cx="30" cy="26" r="11"/>',
        'keris' => '<path d="M31 5 17 19M28 3l8 8M21 17c4 3-1 6 2 9s-3 5-1 9l-6 9c-1-6 2-7 0-11s2-6 0-9l1-5Z"/>',
        'koin' => '<circle cx="24" cy="24" r="17"/><path d="M19 19h10v10H19Z"/><path d="M24 7v5M24 36v5M7 24h5M36 24h5"/>',
        'palu' => '<path d="M12 12 20 6l12 9-7 9-13-9ZM26 21l14 17-4 4-15-16"/>',
        'angin' => '<path d="M5 18h25a6 6 0 1 0-6-6M5 26h33a6 6 0 1 1-6 7M5 34h16a5 5 0 1 1-5 5"/>',
        'mahkota' => '<path d="M8 36 5 14l11 9 8-14 8 14 11-9-3 22ZM9 42h30"/>',
        'mata' => '<path d="M5 24s7-12 19-12 19 12 19 12-7 12-19 12S5 24 5 24Z"/><circle cx="24" cy="24" r="6"/>',
        'jam' => '<circle cx="24" cy="24" r="17"/><path d="M24 13v11l8 5"/>',
        'kompas' => '<circle cx="24" cy="24" r="18"/><path d="m31 17-4 10-10 4 4-10Z"/>',
        'awas' => '<path d="M24 7 43 40H5Z"/><path d="M24 19v10M24 34v1"/>',
        'kalender' => '<rect x="8" y="11" width="32" height="29" rx="4"/><path d="M8 20h32M16 7v8M32 7v8M16 27h3M23 27h3M30 27h3M16 33h3M23 33h3"/>',
        'rumah' => '<path d="m5 25 12-7 3-8h8l3 8 12 7M11 23v17h26V23M20 40V29h8v11M17 18h14"/>',
        'padi' => '<path d="M24 43V16"/><path d="M24 16c-4-3-4-8 0-12 4 4 4 9 0 12ZM24 25c-6 0-9-4-9-9 6 0 9 4 9 9ZM24 25c6 0 9-4 9-9-6 0-9 4-9 9ZM24 35c-6 0-9-4-9-9 6 0 9 4 9 9ZM24 35c6 0 9-4 9-9-6 0-9 4-9 9Z"/>',
        'wuku' => '<circle cx="24" cy="24" r="17"/><circle cx="24" cy="24" r="7"/><path d="M24 7v10M24 31v10M7 24h10M31 24h10M12 12l7 7M29 29l7 7M36 12l-7 7M19 29l-7 7"/>',
    ][$nama] ?? '';
    return '<svg class="bd-ikon" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $garis . '</svg>';
};

/**
 * Kartu dua sisi. $isi: daftar [label, teks] atau ['petikan', label, teks, arti].
 */
$kartu = static function (string $gambar, string $atas, string $judul, string $bawah, array $isi, string $kelas = '', string $lencana = '') use ($e, $ikon): void {
    echo '<article class="watak-kelahiran-card bd-kartu', $kelas !== '' ? ' ' . $kelas : '', '"><div class="weton-name">', $ikon($gambar), '<p>', $e($atas), '</p><h4>', $e($judul), '</h4>';
    if ($bawah !== '') echo '<small>', $e($bawah), '</small>';
    echo $lencana, '</div><div class="watak-kelahiran-body">';
    foreach ($isi as $b) {
        if ($b[0] === 'petikan') {
            echo '<p class="petikan-label">', $e($b[1]), '</p><blockquote>', $e($b[2]), isset($b[3]) ? '<span>' . $e($b[3]) . '</span>' : '', '</blockquote>';
        } else {
            echo '<p class="makna-label">', $e($b[0]), '</p>';
            foreach ((array) $b[1] as $p) echo '<p class="watak-kelahiran-makna">', $e($p), '</p>';
        }
    }
    echo '</div></article>';
};

/** Kartu daftar tanggal: kepala hijau, isi krem. $baris: daftar [judul, keterangan]. */
$daftar = static function (string $gambar, string $judul, string $ket, array $baris, string $kosong = '', string $kelas = '') use ($e, $ikon): void {
    echo '<article class="bd-daftar', $kelas !== '' ? ' ' . $kelas : '', '"><header>', $ikon($gambar), '<h4>', $e($judul), '</h4></header><div>';
    if ($ket !== '') echo '<p>', $e($ket), '</p>';
    if ($baris === []) echo '<p>', $e($kosong), '</p>';
    else {
        echo '<ul>';
        foreach ($baris as [$atas, $bawah]) echo '<li><strong>', $e($atas), '</strong>', $bawah !== '' ? '<span>' . $e($bawah) . '</span>' : '', '</li>';
        echo '</ul>';
    }
    echo '</div></article>';
};
