<?php

/**
 * Tanggal Hijriah menurut pemerintah (Kementerian Agama, kriteria MABIMS).
 *
 * Tabel AWAL dipakai sebagai cadangan. Data yang lebih baru diambil otomatis:
 * tabel MABIMS.dev secara berkala, dan RSS kemenag.go.id menjelang sidang isbat
 * Ramadan, Syawal, serta Zulhijah. Hasil sidang isbat selalu menang.
 * Tanggal berlaku untuk siang hari; bulan dan hari Hijriah berganti saat magrib.
 */
final class KalenderHijriah
{
    public const BULAN = [1 => 'Muharam', 'Safar', 'Rabiulawal', 'Rabiulakhir', 'Jumadilawal', 'Jumadilakhir', 'Rajab', 'Syakban', 'Ramadan', 'Syawal', 'Zulkaidah', 'Zulhijah'];

    /** Tanggal 1 tiap bulan: Kalender Hijriah Indonesia 2026 dan 2027 terbitan Kemenag. */
    public const AWAL = [
        '1447-07' => '2025-12-21', '1447-08' => '2026-01-20', '1447-09' => '2026-02-19', '1447-10' => '2026-03-21', '1447-11' => '2026-04-19', '1447-12' => '2026-05-18',
        '1448-01' => '2026-06-16', '1448-02' => '2026-07-16', '1448-03' => '2026-08-14', '1448-04' => '2026-09-13', '1448-05' => '2026-10-12', '1448-06' => '2026-11-11',
        '1448-07' => '2026-12-10', '1448-08' => '2027-01-09', '1448-09' => '2027-02-08', '1448-10' => '2027-03-10', '1448-11' => '2027-04-08', '1448-12' => '2027-05-08',
        '1449-01' => '2027-06-06', '1449-02' => '2027-07-06', '1449-03' => '2027-08-04', '1449-04' => '2027-09-02', '1449-05' => '2027-10-02', '1449-06' => '2027-10-31',
        '1449-07' => '2027-11-30', '1449-08' => '2027-12-29',
    ];

    /** Bulan yang awalnya diputuskan lewat sidang isbat. */
    public const ISBAT = [9, 10, 12];

    private const SUMBER_TABEL = 'https://api.mabims.dev/api/v1/table';
    private const SUMBER_ISBAT = 'https://kemenag.go.id/rss';

    /** Lokasi simpanan; diganti saat pengujian. */
    public static string $berkas = __DIR__ . '/../data/hijriah.json';

    private static ?array $data = null;

    /** @return array{awal: array<string, string>, isbat: array<string, array{tanggal: string, url: string}>, cek: int, etag: string, sumber: array<string, int>} sumber: waktu terakhir tiap sumber berhasil dibaca */
    public static function data(): array
    {
        if (self::$data !== null) return self::$data;
        $isi = is_readable(self::$berkas) ? json_decode((string) file_get_contents(self::$berkas), true) : null;
        $awal = is_array($isi['awal'] ?? null) && self::sah($isi['awal']) ? $isi['awal'] : self::AWAL;
        $isbat = is_array($isi['isbat'] ?? null) ? $isi['isbat'] : [];
        foreach ($isbat as $kunci => $i) $awal = self::terapkan($awal, $kunci, $i['tanggal']) ?? $awal;
        return self::$data = ['awal' => $awal, 'isbat' => $isbat, 'cek' => (int) ($isi['cek'] ?? 0), 'etag' => (string) ($isi['etag'] ?? ''), 'sumber' => is_array($isi['sumber'] ?? null) ? $isi['sumber'] : []];
    }

    public static function lupakan(): void
    {
        self::$data = null;
    }

    /** @return array{tanggal: int, bulan: int, nama: string, tahun: int, teks: string}|null null kalau di luar tabel */
    public static function get(DateTimeInterface $hari): ?array
    {
        $tgl = $hari->format('Y-m-d');
        $ada = null;
        foreach (self::data()['awal'] as $kunci => $mulai) {
            if ($mulai > $tgl) break;
            $ada = [$kunci, $mulai];
        }
        if ($ada === null || $tgl > self::akhir()) return null;
        [$tahun, $bulan] = array_map('intval', explode('-', $ada[0]));
        $ke = self::selisih($ada[1], $tgl) + 1;
        return ['tanggal' => $ke, 'bulan' => $bulan, 'nama' => self::BULAN[$bulan], 'tahun' => $tahun, 'teks' => $ke . ' ' . self::BULAN[$bulan] . ' ' . $tahun . ' H'];
    }

    /** Hari terakhir yang pasti tercakup. Umur bulan penutup tabel belum diketahui, jadi dihitung 29 hari. */
    public static function akhir(): string
    {
        $awal = self::data()['awal'];
        return self::geser(end($awal), 28);
    }

    public static function mulai(int $tahun, int $bulan): ?string
    {
        return self::data()['awal'][sprintf('%d-%02d', $tahun, $bulan)] ?? null;
    }

    /** Status awal bulan: 'isbat' (sudah diputuskan), 'menunggu' (menanti sidang), atau 'kalender'. */
    public static function status(int $tahun, int $bulan, DateTimeInterface $kini): string
    {
        if (!in_array($bulan, self::ISBAT, true)) return 'kalender';
        $kunci = sprintf('%d-%02d', $tahun, $bulan);
        if (isset(self::data()['isbat'][$kunci])) return 'isbat';
        return (self::mulai($tahun, $bulan) ?? '9999') > $kini->format('Y-m-d') ? 'menunggu' : 'isbat';
    }

    /** Bulan yang sedang ditunggu keputusannya: dari sore tanggal 29 bulan sebelumnya sampai sehari setelah tanggal 1. */
    public static function jendelaIsbat(DateTimeInterface $kini): ?string
    {
        $tgl = $kini->format('Y-m-d');
        foreach (self::data()['awal'] as $kunci => $mulai) {
            if (in_array((int) substr($kunci, 5), self::ISBAT, true) && $tgl >= self::geser($mulai, -2) && $tgl <= self::geser($mulai, 1)) return $kunci;
        }
        return null;
    }

    /** Dipanggil setelah halaman terkirim, supaya pengunjung tidak menunggu. */
    public static function segarkanNanti(): void
    {
        $kini = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
        if (!self::perluCek($kini)) return;
        register_shutdown_function(static function () use ($kini): void {
            if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
            if (function_exists('litespeed_finish_request')) litespeed_finish_request();
            elseif (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
            self::segarkan($kini);
        });
    }

    public static function perluCek(DateTimeInterface $kini): bool
    {
        // Simpanan tanpa catatan sumber berasal dari versi lama, jadi langsung diperbarui.
        if (self::data()['sumber'] === [] && $kini->getTimestamp() - self::data()['cek'] >= 600) return true;
        return $kini->getTimestamp() - self::data()['cek'] >= (self::jendelaIsbat($kini) ? 600 : 21600);
    }

    /** @param (callable(string, string): array{0: int, 1: string, 2: string})|null $ambil pengganti jaringan untuk pengujian */
    public static function segarkan(DateTimeImmutable $kini, ?callable $ambil = null): bool
    {
        $ambil ??= static fn(string $url, string $etag): array => self::ambil($url, $etag);
        $kunci = @fopen(self::$berkas . '.lock', 'c');
        if ($kunci === false || !flock($kunci, LOCK_EX | LOCK_NB)) return false;
        self::lupakan();
        if (!self::perluCek($kini)) return false;

        $isi = is_readable(self::$berkas) ? json_decode((string) file_get_contents(self::$berkas), true) : null;
        $simpan = ['cek' => $kini->getTimestamp(), 'etag' => (string) ($isi['etag'] ?? ''), 'awal' => $isi['awal'] ?? self::AWAL, 'isbat' => $isi['isbat'] ?? [], 'sumber' => $isi['sumber'] ?? []];

        [$kode, $badan, $etag] = $ambil(self::SUMBER_TABEL, $simpan['etag']);
        if ($kode === 200 && ($baru = self::bacaTabel($badan)) !== null) {
            $simpan['awal'] = $baru;
            $simpan['etag'] = $etag;
            $simpan['sumber']['MABIMS.dev'] = $kini->getTimestamp();
        } elseif ($kode === 304) {
            $simpan['sumber']['MABIMS.dev'] = $kini->getTimestamp();
        }
        [$kode, $badan] = $ambil(self::SUMBER_ISBAT, '');
        if ($kode === 200 && str_contains($badan, '<rss')) {
            $simpan['isbat'] = array_merge($simpan['isbat'], self::bacaIsbat($badan));
            $simpan['sumber']['Kementerian Agama'] = $kini->getTimestamp();
        }

        $sementara = self::$berkas . '.' . getmypid() . '.tmp';
        $ok = @file_put_contents($sementara, json_encode($simpan, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) !== false && @rename($sementara, self::$berkas);
        self::lupakan();
        flock($kunci, LOCK_UN);
        return $ok;
    }

    /** @return array<string, string>|null */
    public static function bacaTabel(string $json): ?array
    {
        $peta = json_decode($json, true)['gregorian_to_hijri'] ?? null;
        if (!is_array($peta)) return null;
        $awal = [];
        foreach ($peta as $masehi => $hijriah) {
            if (is_string($hijriah) && preg_match('~^(\d{4}-\d{2})-01$~', $hijriah, $m) && $m[1] >= array_key_first(self::AWAL)) $awal[$m[1]] = (string) $masehi;
        }
        ksort($awal);
        return self::sah($awal) ? $awal : null;
    }

    /**
     * Mencari pengumuman pemerintah seperti "Pemerintah Tetapkan 1 Syawal 1447 H Bertepatan 21 Maret 2026".
     * @return array<string, array{tanggal: string, url: string}>
     */
    public static function bacaIsbat(string $rss): array
    {
        $bulanMasehi = ['januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4, 'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8, 'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12];
        $hasil = [];
        preg_match_all('~<item>(.*?)</item>~s', $rss, $item);
        foreach ($item[1] as $x) {
            $ambil = static fn(string $tag): string => preg_match("~<$tag>(?:<!\\[CDATA\\[)?(.*?)(?:\\]\\]>)?</$tag>~s", $x, $m) ? trim(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8')) : '';
            $judul = $ambil('title');
            if (!preg_match('~\b(Pemerintah|Kemenag|Kementerian Agama|Menag|Menteri Agama)\b.*\btetapkan\b~i', $judul)) continue;
            if (preg_match('~\b(Muhammadiyah|Persis|Saudi|prediksi|perkira\w*|belum|akan|jika|kapan)\b~i', $judul)) continue;
            if (!preg_match('~\b1\s+(Ramadh?an|Syawal|D?zulhijj?ah)\s+(14\d\d)\b(.*)$~i', $judul, $m)) continue;
            $bulan = match (strtolower($m[1])[0]) { 'r' => 9, 's' => 10, default => 12 };
            if (!preg_match('~\b(\d{1,2})\s+(' . implode('|', array_keys($bulanMasehi)) . ')\b~i', $m[3], $t)) continue;
            $kunci = $m[2] . '-' . sprintf('%02d', $bulan);
            $rencana = self::data()['awal'][$kunci] ?? null;
            if ($rencana === null) continue;
            // Tahun kadang tidak ditulis di judul; tanggalnya tetap harus dalam jarak satu hari dari kalender.
            $tanggal = sprintf('%s-%02d-%02d', substr($rencana, 0, 4), $bulanMasehi[strtolower($t[2])], (int) $t[1]);
            $terbit = strtotime($ambil('pubDate'));
            if ($terbit === false || $terbit < strtotime(self::geser($rencana, -3)) || self::terapkan(self::data()['awal'], $kunci, $tanggal) === null) continue;
            $url = $ambil('link');
            $hasil[$kunci] = ['tanggal' => $tanggal, 'url' => str_starts_with($url, 'https://kemenag.go.id/') ? $url : 'https://kemenag.go.id/'];
        }
        return $hasil;
    }

    /**
     * Memasang tanggal 1 hasil sidang isbat. Bulan sesudahnya ikut disesuaikan supaya umurnya tetap 29 atau 30 hari.
     * @param array<string, string> $awal
     * @return array<string, string>|null null kalau tanggalnya tidak masuk akal
     */
    public static function terapkan(array $awal, string $kunci, string $tanggal): ?array
    {
        if (!isset($awal[$kunci]) || abs(self::selisih($awal[$kunci], $tanggal)) > 1) return null;
        $semua = array_keys($awal);
        $i = array_search($kunci, $semua, true);
        if ($i > 0 && !in_array(self::selisih($awal[$semua[$i - 1]], $tanggal), [29, 30], true)) return null;
        $awal[$kunci] = $tanggal;
        for ($i++; $i < count($semua); $i++) {
            $umur = self::selisih($awal[$semua[$i - 1]], $awal[$semua[$i]]);
            if ($umur === 29 || $umur === 30) break;
            $awal[$semua[$i]] = self::geser($awal[$semua[$i - 1]], $umur > 30 ? 30 : 29);
        }
        return $awal;
    }

    /** Tabel diterima kalau bulannya berurutan, umurnya 29 atau 30 hari, dan tidak jauh dari kalender Kemenag yang tersimpan. */
    private static function sah(array $awal): bool
    {
        $kunci = array_keys($awal);
        if ($kunci === [] || $kunci[0] !== array_key_first(self::AWAL) || end($kunci) < array_key_last(self::AWAL)) return false;
        foreach ($awal as $k => $tgl) {
            if (!is_string($tgl) || !preg_match('~^\d{4}-\d{2}-\d{2}$~', $tgl)) return false;
            if (isset(self::AWAL[$k]) && abs(self::selisih(self::AWAL[$k], $tgl)) > 1) return false;
        }
        for ($i = 1; $i < count($kunci); $i++) {
            [$y, $m] = array_map('intval', explode('-', $kunci[$i - 1]));
            if ($kunci[$i] !== ($m === 12 ? sprintf('%d-01', $y + 1) : sprintf('%d-%02d', $y, $m + 1))) return false;
            if (!in_array(self::selisih($awal[$kunci[$i - 1]], $awal[$kunci[$i]]), [29, 30], true)) return false;
        }
        return true;
    }

    private static function selisih(string $dari, string $ke): int
    {
        $utc = new DateTimeZone('UTC');
        return (int) (new DateTimeImmutable($dari, $utc))->diff(new DateTimeImmutable($ke, $utc))->format('%r%a');
    }

    private static function geser(string $tgl, int $hari): string
    {
        return (new DateTimeImmutable($tgl, new DateTimeZone('UTC')))->modify(sprintf('%+d days', $hari))->format('Y-m-d');
    }

    /** @return array{0: int, 1: string, 2: string} kode HTTP, isi, ETag */
    private static function ambil(string $url, string $etag): array
    {
        if (!function_exists('curl_init')) return [0, '', ''];
        $etagBaru = '';
        $c = curl_init($url);
        curl_setopt_array($c, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_TIMEOUT => 8, CURLOPT_ENCODING => '',
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; KalenderHijriah/1.0)',
            CURLOPT_HTTPHEADER => $etag !== '' ? ['If-None-Match: ' . $etag] : [],
            CURLOPT_HEADERFUNCTION => static function ($c, string $baris) use (&$etagBaru): int {
                if (stripos($baris, 'etag:') === 0) $etagBaru = trim(substr($baris, 5));
                return strlen($baris);
            },
        ]);
        $isi = curl_exec($c);
        $kode = (int) curl_getinfo($c, CURLINFO_RESPONSE_CODE);
        return [$kode, is_string($isi) ? $isi : '', $etagBaru];
    }
}
