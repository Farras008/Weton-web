<?php
require_once __DIR__ . '/KalenderHijriah.php';
require_once __DIR__ . '/KalenderJawa.php';

/** Hari libur nasional, cuti bersama, dan hari besar Islam untuk satu tanggal. */
final class HariBesar
{
    /**
     * SKB 3 Menteri. Libur yang mengikuti tanggal Hijriah tidak ditulis di sini:
     * tanggalnya dihitung dari KalenderHijriah supaya ikut hasil sidang isbat.
     */
    public const SKB = [
        2026 => [
            'nomor' => 'Nomor 1497, 2, dan 5 Tahun 2025',
            'libur' => ['01-01' => 'Tahun Baru 2026 Masehi', '02-17' => 'Tahun Baru Imlek 2577', '03-19' => 'Hari Suci Nyepi, Tahun Baru Saka 1948', '04-03' => 'Wafat Yesus Kristus', '04-05' => 'Kebangkitan Yesus Kristus (Paskah)', '05-01' => 'Hari Buruh Internasional', '05-14' => 'Kenaikan Yesus Kristus', '05-31' => 'Hari Raya Waisak 2570', '06-01' => 'Hari Lahir Pancasila', '08-17' => 'Hari Kemerdekaan Republik Indonesia', '12-25' => 'Hari Raya Natal'],
            'cuti' => ['02-16' => 'Tahun Baru Imlek', '03-18' => 'Nyepi', '03-20' => 'Idulfitri', '03-23' => 'Idulfitri', '03-24' => 'Idulfitri', '05-15' => 'Kenaikan Yesus Kristus', '05-28' => 'Iduladha', '12-24' => 'Natal'],
        ],
        2027 => [
            'nomor' => 'Nomor 1205, 3, dan 2 Tahun 2026',
            'libur' => ['01-01' => 'Tahun Baru 2027 Masehi', '02-06' => 'Tahun Baru Imlek 2578', '03-08' => 'Hari Suci Nyepi, Tahun Baru Saka 1949', '03-26' => 'Wafat Yesus Kristus', '03-28' => 'Kebangkitan Yesus Kristus (Paskah)', '05-01' => 'Hari Buruh Internasional', '05-06' => 'Kenaikan Yesus Kristus', '05-20' => 'Hari Raya Waisak 2571', '06-01' => 'Hari Lahir Pancasila', '08-17' => 'Hari Kemerdekaan Republik Indonesia', '12-25' => 'Hari Raya Natal'],
            'cuti' => ['02-05' => 'Tahun Baru Imlek', '03-09' => 'Idulfitri', '03-12' => 'Idulfitri', '03-15' => 'Idulfitri', '03-25' => 'Wafat Yesus Kristus', '05-18' => 'Iduladha', '05-19' => 'Waisak', '12-24' => 'Natal'],
        ],
    ];

    /** bulan-tanggal Hijriah => [nama, termasuk libur nasional] */
    private const ISLAM = [
        '1-1' => ['Tahun Baru Islam', true], '1-10' => ['Hari Asyura', false], '3-12' => ['Maulid Nabi Muhammad saw.', true], '7-27' => ['Isra Mikraj Nabi Muhammad saw.', true],
        '8-15' => ['Nisfu Syakban', false], '9-1' => ['Awal puasa Ramadan', false], '9-17' => ['Nuzululquran', false], '10-1' => ['Idulfitri', true], '10-2' => ['Idulfitri hari kedua', true],
        '12-9' => ['Hari Arafah', false], '12-10' => ['Iduladha', true],
    ];

    /** @return list<array{nama: string, jenis: string, tunggu: bool}> jenis: libur, cuti, islam, jawa */
    public static function pada(DateTimeImmutable $hari, DateTimeImmutable $kini): array
    {
        $skb = self::SKB[(int) $hari->format('Y')] ?? null;
        $md = $hari->format('m-d');
        $hasil = [];
        if (isset($skb['libur'][$md])) $hasil[] = ['nama' => $skb['libur'][$md], 'jenis' => 'libur', 'tunggu' => false];
        $h = KalenderHijriah::get($hari);
        if ($h !== null && isset(self::ISLAM[$h['bulan'] . '-' . $h['tanggal']])) {
            [$nama, $libur] = self::ISLAM[$h['bulan'] . '-' . $h['tanggal']];
            $hasil[] = ['nama' => $nama . ' ' . $h['tahun'] . ' H', 'jenis' => $libur && $skb !== null ? 'libur' : 'islam', 'tunggu' => KalenderHijriah::status($h['tahun'], $h['bulan'], $kini) === 'menunggu'];
        }
        // Cuti bersama yang bertepatan dengan libur nasional tidak ditulis dua kali.
        if (isset($skb['cuti'][$md]) && !in_array('libur', array_column($hasil, 'jenis'), true)) $hasil[] = ['nama' => 'Cuti bersama ' . $skb['cuti'][$md], 'jenis' => 'cuti', 'tunggu' => false];
        $j = KalenderJawa::get($hari);
        if ($j['tanggal'] === 1 && $j['bulan'] === 'Sura') $hasil[] = ['nama' => '1 Sura, tahun baru Jawa ' . $j['tahun'], 'jenis' => 'jawa', 'tunggu' => false];
        return $hasil;
    }
}
