<?php
require_once __DIR__ . '/ArticleData.php';
require_once __DIR__ . '/BirthArticle.php';
require_once __DIR__ . '/KalenderJawa.php';
require_once __DIR__ . '/KalenderHijriah.php';
require_once __DIR__ . '/HariBesar.php';

/** Data untuk halaman /kalender/ dan /kalender/<bulan>-<tahun>/. */
final class Kalender
{
    public const TERBIT = '2026-12-24';
    public const AWAL = '2026-01-01';

    public static function path(?DateTimeInterface $bulan = null): string
    {
        return $bulan === null ? '/kalender/' : '/kalender/' . strtolower(BirthArticle::BULAN[(int) $bulan->format('n')]) . '-' . $bulan->format('Y') . '/';
    }

    /** Tanggal 1 bulan yang diminta, atau null kalau alamatnya salah atau di luar jangkauan data Hijriah. */
    public static function dariSlug(string $slug): ?DateTimeImmutable
    {
        if (!preg_match('~^([a-z]+)-(\d{4})$~', $slug, $m)) return null;
        $bulan = array_search($m[1], array_map('strtolower', BirthArticle::BULAN), true);
        if ($bulan === false) return null;
        $awal = new DateTimeImmutable(sprintf('%s-%02d-01', $m[2], $bulan), new DateTimeZone('Asia/Jakarta'));
        return self::tersedia($awal) ? $awal : null;
    }

    public static function tersedia(DateTimeImmutable $awalBulan): bool
    {
        return $awalBulan->format('Y-m-d') >= self::AWAL && $awalBulan->format('Y-m-t') <= KalenderHijriah::akhir();
    }

    /** @return list<DateTimeImmutable> tanggal 1 semua bulan yang punya halaman */
    public static function semuaBulan(): array
    {
        $hasil = [];
        for ($b = new DateTimeImmutable(self::AWAL, new DateTimeZone('Asia/Jakarta')); self::tersedia($b); $b = $b->modify('+1 month')) $hasil[] = $b;
        return $hasil;
    }

    public static function tgl(DateTimeInterface $d, bool $tahun = true): string
    {
        return $d->format('j') . ' ' . BirthArticle::BULAN[(int) $d->format('n')] . ($tahun ? ' ' . $d->format('Y') : '');
    }

    /** Semua keterangan satu hari. */
    public static function hari(DateTimeImmutable $d, DateTimeImmutable $kini): array
    {
        $n = BirthArticle::neptu($d);
        $j = KalenderJawa::get($d);
        return [
            'tanggal' => $d, 'hari' => $n['hari'], 'pasaran' => $n['pasaran'], 'weton' => $n['weton'], 'neptu' => $n['totalNeptu'], 'link' => BirthArticle::wetonPath($n['weton']),
            'masehi' => self::tgl($d), 'jawa' => $j, 'jawaTeks' => $j['tanggal'] . ' ' . $j['bulan'] . ' ' . $j['tahun'], 'hijriah' => KalenderHijriah::get($d), 'besar' => HariBesar::pada($d, $kini),
        ];
    }

    /** @return list<array> */
    public static function bulan(DateTimeImmutable $awal, DateTimeImmutable $kini): array
    {
        return array_map(static fn(int $i): array => self::hari($awal->modify("+$i days"), $kini), range(0, (int) $awal->format('t') - 1));
    }

    /** @return list<array> hari yang punya libur nasional, cuti bersama, atau hari besar */
    public static function mendatang(DateTimeImmutable $kini, int $jumlah): array
    {
        $hasil = [];
        for ($i = 0; $i < 400 && count($hasil) < $jumlah; $i++) {
            $h = self::hari($kini->modify("+$i days"), $kini);
            if ($h['besar'] !== []) $hasil[] = $h;
        }
        return $hasil;
    }

    /** Tanggal 1 Ramadan, Syawal, atau Zulhijah terdekat yang belum lewat. */
    public static function berikutnya(int $bulan, DateTimeImmutable $kini): ?array
    {
        foreach (KalenderHijriah::data()['awal'] as $kunci => $mulai) {
            if ((int) substr($kunci, 5) !== $bulan || $mulai < $kini->format('Y-m-d')) continue;
            return ['tahun' => (int) $kunci, 'tanggal' => new DateTimeImmutable($mulai, $kini->getTimezone()), 'status' => KalenderHijriah::status((int) $kunci, $bulan, $kini), 'url' => KalenderHijriah::data()['isbat'][$kunci]['url'] ?? null];
        }
        return null;
    }

    /** Kapan tiap sumber Hijriah terakhir berhasil dibaca; kosong kalau belum pernah. */
    public static function pemeriksaan(): string
    {
        $teks = [];
        foreach (KalenderHijriah::data()['sumber'] as $nama => $waktu) {
            $w = (new DateTimeImmutable('@' . (int) $waktu))->setTimezone(new DateTimeZone('Asia/Jakarta'));
            $teks[] = $nama . ' pada ' . self::tgl($w) . ' pukul ' . $w->format('H.i') . ' WIB';
        }
        return $teks === [] ? '' : 'Data Hijriah terakhir diperiksa: ' . implode(', ', $teks) . '.';
    }

    /** Kalimat tentang selisih tanggal Jawa dan Hijriah pada satu hari. */
    public static function selisih(array $h): string
    {
        $hij = $h['hijriah'];
        if ($hij === null) return '';
        $awal = 'Pada ' . $h['masehi'] . ', kalender Kementerian Agama menunjuk ' . $hij['teks'] . ' sedangkan kalender Jawa menunjuk ' . $h['jawaTeks'] . '.';
        $beda = $hij['tanggal'] - $h['jawa']['tanggal'];
        if (KalenderJawa::BULAN[$hij['bulan'] - 1] !== $h['jawa']['bulan']) return $awal . ' Keduanya sedang berada di pergantian bulan, dan salah satunya sudah lebih dulu berganti.';
        return $awal . ($beda === 0 ? ' Keduanya sejalan.' : ' Selisihnya ' . abs($beda) . ' hari, dan itu wajar.');
    }

    /** @return array<string, string> */
    public static function tanya(array $h, DateTimeImmutable $kini): array
    {
        $minggu = $kini->modify('+' . ((7 - (int) $kini->format('w')) % 7) . ' days');
        $m = self::hari($minggu, $kini);
        $mk = BirthArticle::wetonBerikutnya('Minggu Kliwon', $kini, 2);
        $r = self::berikutnya(9, $kini);
        $hasil = [
            'Hari ini hari apa dan pasarannya apa?' => 'Hari ini ' . $h['hari'] . ', ' . $h['masehi'] . '. Pasarannya ' . $h['pasaran'] . ', jadi orang Jawa menyebutnya ' . $h['weton'] . '. Neptunya ' . $h['neptu'] . '.',
            'Hari ini tanggal berapa Hijriah?' => $h['hijriah'] === null ? 'Tabel Hijriah pemerintah untuk hari ini belum tersedia.' : 'Hari ini ' . $h['hijriah']['teks'] . ' menurut kalender Kementerian Agama. Setelah magrib, tanggal Hijriah berganti ke hari berikutnya.',
            'Hari ini tanggal berapa menurut kalender Jawa?' => 'Hari ini ' . $h['jawaTeks'] . ', tahun ' . $h['jawa']['namaTahun'] . ', wuku ' . $h['jawa']['wuku'] . '.',
            'Minggu ini Minggu apa?' => ($minggu == $kini ? 'Hari ini, ' : 'Hari Minggu terdekat, ') . $m['masehi'] . ', adalah ' . $m['weton'] . ($m['hijriah'] ? ', bertepatan dengan ' . $m['hijriah']['teks'] : '') . ' dan ' . $m['jawaTeks'] . '.',
            'Kapan Minggu Kliwon berikutnya?' => ($mk[0] == $kini ? 'Hari ini Minggu Kliwon. Sesudah itu, Minggu Kliwon datang lagi pada ' . self::tgl($mk[1]) : 'Minggu Kliwon berikutnya jatuh pada ' . self::tgl($mk[0]) . ', lalu ' . self::tgl($mk[1])) . '. Weton yang sama selalu kembali setiap 35 hari.',
        ];
        if ($r) $hasil['Kapan 1 Ramadan ' . $r['tahun'] . ' H?'] = '1 Ramadan ' . $r['tahun'] . ' H ' . ($r['status'] === 'isbat' ? 'ditetapkan pemerintah jatuh pada ' : 'menurut kalender Kementerian Agama diperkirakan jatuh pada ') . BirthArticle::neptu($r['tanggal'])['hari'] . ', ' . self::tgl($r['tanggal']) . '.' . ($r['status'] === 'isbat' ? '' : ' Kepastiannya menunggu sidang isbat, dan halaman ini menyesuaikan setelah hasilnya diumumkan.');
        $hasil['Apakah tanggal Hijriah di sini sama dengan kalender Muhammadiyah?'] = 'Bisa berbeda satu hari. Halaman ini mengikuti pemerintah. Muhammadiyah memakai Kalender Hijriah Global Tunggal dengan aturan yang berbeda.';
        return $hasil;
    }
}
