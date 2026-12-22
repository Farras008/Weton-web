<?php

require_once __DIR__ . '/Hari.php';
require_once __DIR__ . '/Pasaran.php';
require_once __DIR__ . '/NeptuCalculator.php';
require_once __DIR__ . '/ArtikelWatakWeton.php';
require_once __DIR__ . '/ArtikelWatakTanggal.php';
require_once __DIR__ . '/ArtikelIndukWeton.php';
require_once __DIR__ . '/ArtikelKisahWeton.php';
require_once __DIR__ . '/KalenderJawa.php';

/**
 * Artikel per tanggal lahir, dibangkitkan dari satu template.
 *
 * Artikel gratis sengaja dibatasi pada tiga metode: neptu, watak weton (No. 100),
 * dan watak tanggal lahir (No. 101). Bagian lain hanya ada di laporan berbayar.
 */
final class BirthArticle
{
    /** Tahun yang sudah terbit. */
    public const TAHUN_TERBIT = [1990, 1991, 1992, 1993, 1994, 1995, 1996, 1997, 1998, 1999, 2000, 2001, 2002, 2003, 2004, 2005, 2006, 2007, 2008, 2009, 2010];

    public const WAKTU_BACA = '4 menit baca';

    public const TERBIT = '2026-12-22';

    /** Tanggal perubahan isi terakhir. Ubah hanya kalau isi artikelnya memang berubah. */
    public const DIPERBARUI = '2026-12-22';

    /** Tahun yang diajukan lewat sitemap. Tambah bertahap sesuai hasil di Search Console. */
    public const TAHUN_SITEMAP = [1998];

    public const BULAN = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    public static function slug(DateTimeImmutable $date): string
    {
        return 'weton-' . $date->format('j') . '-' . strtolower(self::BULAN[(int) $date->format('n')]) . '-' . $date->format('Y');
    }

    public static function path(DateTimeImmutable $date): string
    {
        return '/artikel/' . self::slug($date) . '/';
    }

    public static function yearPath(int $year): string
    {
        return '/artikel/weton-kelahiran-' . $year . '/';
    }

    public static function label(DateTimeImmutable $date): string
    {
        return $date->format('j') . ' ' . self::BULAN[(int) $date->format('n')] . ' ' . $date->format('Y');
    }

    public static function isPublished(DateTimeImmutable $date): bool
    {
        return in_array((int) $date->format('Y'), self::TAHUN_TERBIT, true);
    }

    public static function dateFromSlug(string $slug): ?DateTimeImmutable
    {
        if (!preg_match('/^weton-([1-9]\d?)-([a-z]+)-(\d{4})$/D', $slug, $m)) return null;
        $month = array_search(ucfirst($m[2]), self::BULAN, true);
        if ($month === false || !checkdate($month, (int) $m[1], (int) $m[3])) return null;
        $date = new DateTimeImmutable(sprintf('%s-%02d-%02d', $m[3], $month, $m[1]));
        return self::isPublished($date) ? $date : null;
    }

    public static function yearFromSlug(string $slug): ?int
    {
        if (!preg_match('/^weton-kelahiran-(\d{4})$/D', $slug, $m)) return null;
        return in_array((int) $m[1], self::TAHUN_TERBIT, true) ? (int) $m[1] : null;
    }

    /** @return iterable<DateTimeImmutable> */
    public static function datesInYear(int $year): iterable
    {
        for ($date = new DateTimeImmutable($year . '-01-01'); (int) $date->format('Y') === $year; $date = $date->modify('+1 day')) {
            yield $date;
        }
    }

    public static function neptu(DateTimeImmutable $date): array
    {
        $day = $date->format('Y-m-d');
        return hitungNeptu(Hari::get($day), Pasaran::get($day));
    }

    /** Judul bergaya berita. Tanggal dan weton selalu disebut; polanya bergantian menurut urutan hari. */
    public static function title(DateTimeImmutable $date): string
    {
        $neptu = self::neptu($date);
        $label = self::label($date);
        $nama = $neptu['weton'];
        $kuat = self::judul(ArtikelWatakWeton::get($nama)['kuat']);
        // Digeser tiap lima hari supaya satu pasaran tidak selalu mendapat pola judul yang sama.
        $n = (int) $date->format('z');
        return match ((self::variasi($date) + intdiv($n, 5)) % 5) {
            0 => "Lahir $label? Wetonmu $nama, Begini Wataknya Menurut Primbon",
            1 => "Weton $label Jatuh pada $nama, Dikenal dengan $kuat",
            2 => "Kelahiran $label Ternyata $nama, Ini Kekuatan dan Hal yang Perlu Dijaga",
            3 => "Watak $nama $label: Unggul Berkat $kuat",
            4 => "Arti Lahir $label: $nama Neptu {$neptu['totalNeptu']} dan Jadwal Wetonannya",
        };
    }

    public static function excerpt(DateTimeImmutable $date): string
    {
        $tanggal = ArtikelWatakTanggal::get((int) $date->format('j'));
        $text = ArtikelWatakWeton::get(self::neptu($date)['weton'])['ringkas'];
        return $tanggal === null ? $text : $text . ' Tanggal ' . $date->format('j') . ': ' . lcfirst($tanggal['ringkas']);
    }

    public static function wetonPath(string $weton): string
    {
        return '/artikel/weton-' . str_replace(' ', '-', strtolower($weton)) . '/';
    }

    public static function wetonFromSlug(string $slug): ?string
    {
        if (!preg_match('/^weton-([a-z]+)-([a-z]+)$/D', $slug, $m)) return null;
        $weton = ucfirst($m[1]) . ' ' . ucfirst($m[2]);
        return isset(ArtikelWatakWeton::DATA[$weton]) ? $weton : null;
    }

    public static function judulInduk(string $weton): string
    {
        return 'Weton ' . $weton . ': Neptu, Watak, dan Daftar Tanggal Lahir';
    }

    public static function neptuWeton(string $weton): array
    {
        return hitungNeptu(...explode(' ', $weton));
    }

    /** @return list<DateTimeImmutable> kemunculan weton mulai tanggal yang diberikan */
    public static function wetonBerikutnya(string $weton, DateTimeImmutable $mulai, int $jumlah): array
    {
        while (self::neptu($mulai)['weton'] !== $weton) $mulai = $mulai->modify('+1 day');
        return array_map(static fn(int $i): DateTimeImmutable => $mulai->modify('+' . (35 * $i) . ' days'), range(0, $jumlah - 1));
    }

    /** @return list<DateTimeImmutable> */
    public static function tanggalWeton(string $weton, int $year): array
    {
        $dates = self::wetonBerikutnya($weton, new DateTimeImmutable($year . '-01-01'), 11);
        return array_values(array_filter($dates, static fn(DateTimeImmutable $d): bool => (int) $d->format('Y') === $year));
    }

    private static function judul(string $text): string
    {
        $kecil = ['dan', 'di', 'dari', 'yang', 'saat', 'pada', 'dalam', 'lewat', 'untuk', 'sejak'];
        return implode(' ', array_map(static fn(string $w): string => in_array($w, $kecil, true) ? $w : ucfirst($w), explode(' ', $text)));
    }

    public static function monthPath(int $year, int $month): string
    {
        return '/artikel/weton-' . strtolower(self::BULAN[$month]) . '-' . $year . '/';
    }

    /** @return array{int, int}|null tahun dan bulan */
    public static function monthFromSlug(string $slug): ?array
    {
        if (!preg_match('/^weton-([a-z]+)-(\d{4})$/D', $slug, $m)) return null;
        $month = array_search(ucfirst($m[1]), self::BULAN, true);
        return $month !== false && in_array((int) $m[2], self::TAHUN_TERBIT, true) ? [(int) $m[2], $month] : null;
    }

    /** @return list<DateTimeImmutable> */
    public static function datesInMonth(int $year, int $month): array
    {
        $first = new DateTimeImmutable(sprintf('%04d-%02d-01', $year, $month));
        $dates = [];
        for ($i = 0; $i < (int) $first->format('t'); $i++) $dates[] = $first->modify("+$i days");
        return $dates;
    }

    /**
     * Satu artikel per hari mulai hari ini, dengan tahun lahir yang bergantian,
     * sehingga daftar berganti tiap hari dan tidak berisi tanggal yang sama.
     * @return list<DateTimeImmutable>
     */
    public static function feed(DateTimeImmutable $today, int $limit): array
    {
        $jumlah = count(self::TAHUN_TERBIT);
        $dates = [];
        for ($i = 0; count($dates) < $limit && $i < 366; $i++) {
            $day = $today->modify("+$i days");
            for ($j = 0; $j < $jumlah; $j++) {
                $year = self::TAHUN_TERBIT[((int) $day->format('z') * 8 + $j) % $jumlah];
                if (!checkdate((int) $day->format('n'), (int) $day->format('j'), $year)) continue;
                $dates[] = new DateTimeImmutable($year . $day->format('-m-d'));
                break;
            }
        }
        return $dates;
    }

    /** Penentu variasi kalimat: berbeda menurut hari dan tahun, dan tetap untuk tiap tanggal. */
    private static function variasi(DateTimeImmutable $date): int
    {
        return (int) $date->format('z') + (int) $date->format('Y') - 1998 + 45;
    }

    public static function build(DateTimeImmutable $date): array
    {
        $neptu = self::neptu($date);
        $weton = ArtikelWatakWeton::get($neptu['weton']);
        $tanggal = ArtikelWatakTanggal::get((int) $date->format('j'));
        $label = self::label($date);
        $malam = $date->modify('+1 day');

        // Weton berulang tepat 35 hari sekali.
        $wetonan = [];
        for ($i = 1; $i <= 10; $i++) $wetonan[] = $date->modify('+' . (35 * $i) . ' days');

        $ulangTahun = [];
        for ($year = (int) $date->format('Y') + 1; $year <= (int) $date->format('Y') + 80 && count($ulangTahun) < 5; $year++) {
            if (!checkdate((int) $date->format('n'), (int) $date->format('j'), $year)) continue;
            $birthday = $date->setDate($year, (int) $date->format('n'), (int) $date->format('j'));
            if (self::neptu($birthday)['weton'] === $neptu['weton']) {
                $ulangTahun[] = ['date' => $birthday, 'usia' => $year - (int) $date->format('Y')];
            }
        }

        return [
            'date' => $date,
            'label' => $label,
            'title' => self::title($date),
            'description' => 'Lahir ' . $label . '? Wetonmu ' . $neptu['weton'] . ' dengan neptu ' . $neptu['totalNeptu'] . '. Baca watak kelahiran, arti tanggal lahir, dan jadwal wetonanmu.',
            'neptu' => $neptu,
            'weton' => $weton,
            'tanggal' => $tanggal,
            'perpaduan' => self::perpaduan($date, $neptu['weton'], $weton, $tanggal),
            'jawa' => KalenderJawa::get($date),
            'hariKe' => (int) $date->format('z') + 1,
            'wetonan' => $wetonan,
            'ulangTahun' => $ulangTahun,
            'malam' => ['date' => $malam, 'neptu' => self::neptu($malam)],
            'sebelum' => $date->modify('-1 day'),
            'sesudah' => $malam,
        ];
    }

    /** @return list<string> */
    private static function perpaduan(DateTimeImmutable $date, string $nama, array $weton, ?array $tanggal): array
    {
        $tgl = $date->format('j');
        if ($tanggal === null) {
            return [
                'Karena tanggal 31 tidak dibahas dalam Primbon, gambaran untuk kelahiran ini bertumpu pada wetonnya, yaitu ' . $nama . '. Bekal utamanya adalah ' . $weton['kuat'] . '.',
                'Hal yang perlu dijaga adalah ' . $weton['ujian'] . '. Keduanya sebaiknya dibaca bersama, karena kekuatan dan kelemahan sering berasal dari sifat yang sama.',
            ];
        }

        $pembuka = [
            "Weton $nama membawa {$weton['kuat']}, sedangkan tanggal $tgl menambahkan {$tanggal['kuat']}. Kalau keduanya dipakai bersama, hasilnya bisa menjadi bekal yang kuat untuk bekerja maupun bergaul.",
            "Ada dua bekal yang bertemu pada kelahiran ini: {$weton['kuat']} dari $nama, dan {$tanggal['kuat']} dari tanggal $tgl. Yang satu bisa menguatkan yang lain, terutama saat menghadapi pilihan penting.",
            "Kalau dua bacaan tadi digabung, terlihat pribadi dengan {$weton['kuat']} sekaligus {$tanggal['kuat']}. Tidak semua orang yang lahir sebagai $nama punya tambahan ini, karena tanggal lahirnya berbeda-beda.",
        ];
        $penutup = [
            "Sisi yang perlu dijaga juga ada dua, yaitu {$weton['ujian']} dan {$tanggal['ujian']}. Tidak perlu diperbaiki sekaligus. Pilih satu yang paling terasa, lalu latih pelan-pelan.",
            "Sebagai penyeimbang, perhatikan {$weton['ujian']} serta {$tanggal['ujian']}. Dengan menyadarinya lebih awal, dua hal ini bisa berubah menjadi pelajaran, bukan hambatan.",
            "Tantangannya ada pada {$weton['ujian']} dan {$tanggal['ujian']}. Orang terdekat biasanya lebih dulu melihatnya, jadi tidak ada salahnya bertanya kepada mereka.",
        ];
        $n = self::variasi($date);
        return [$pembuka[$n % 3], $penutup[intdiv($n, 3) % 3]];
    }
}
