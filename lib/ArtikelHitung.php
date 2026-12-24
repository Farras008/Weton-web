<?php
require_once __DIR__ . '/KalenderJawa.php';
require_once __DIR__ . '/BirthArticle.php';

/** Bagian artikel yang dihitung dari kalender, supaya jadwalnya tidak pernah kedaluwarsa. */
final class ArtikelHitung
{
    /** Pranata mangsa: nama, tanggal mulai (bulan, hari), umur, keadaan alam. */
    public const MANGSA = [
        ['Kasa', 6, 22, '41 hari', 'Daun gugur, awal kemarau'], ['Karo', 8, 2, '23 hari', 'Tanah kering dan retak'],
        ['Katelu', 8, 25, '24 hari', 'Sumur mulai mengering'], ['Kapat', 9, 18, '25 hari', 'Akhir kemarau'],
        ['Kalima', 10, 13, '27 hari', 'Hujan mulai turun, siapkan benih'], ['Kanem', 11, 9, '43 hari', 'Membajak dan menyemai padi'],
        ['Kapitu', 12, 22, '43 hari', 'Hujan lebat, waspada banjir'], ['Kawolu', 2, 3, '26 atau 27 hari', 'Padi tumbuh, waspada hama'],
        ['Kasanga', 3, 1, '25 hari', 'Padi berbunga dan berisi'], ['Kasadasa', 3, 26, '24 hari', 'Padi mulai menguning'],
        ['Desta', 4, 19, '23 hari', 'Musim panen'], ['Sada', 5, 12, '41 hari', 'Menjemur dan menyimpan padi'],
    ];

    private const TALIWANGKE = [['Wuye', 1], ['Wayang', 2], ['Landep', 3], ['Warigalit', 4], ['Kuningan', 5], ['Kuruwelut', 6]];
    private const SAMPARWANGKE = [['Sinta', 1], ['Warigalit', 1], ['Langkir', 1], ['Tambir', 1], ['Bala', 1]];

    public static function hariIni(): DateTimeImmutable
    {
        return (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->setTime(0, 0);
    }

    /** @return list<string|array> blok untuk ArticleData::render() */
    public static function blok(string $jenis, string $isi = '', ?DateTimeImmutable $hariIni = null): array
    {
        $kini = $hariIni ?? self::hariIni();
        return match ($jenis) {
            'wuku-kini' => self::wukuKini($kini),
            'wuku-semua' => [['tabel' => [['Urutan', 'Wuku', 'Mulai berikutnya'], array_map(static fn(int $i, string $w): array => [(string) ($i + 1), self::link($w, 'wuku-' . strtolower($w)), self::tgl(self::mulaiWuku($w, $kini, 1)[0])], array_keys(KalenderJawa::WUKU), KalenderJawa::WUKU)]]],
            'wuku-weton' => self::wukuWeton($isi),
            'wuku-jadwal' => [['tabel' => [['Mulai (Minggu)', 'Berakhir (Sabtu)'], array_map(static fn(DateTimeImmutable $d): array => [self::tgl($d), self::tgl($d->modify('+6 days'))], self::mulaiWuku($isi, $kini, 4))]], 'Hari Jawa berganti saat matahari terbenam. Jadi, bayi yang lahir pada Sabtu malam terakhir sudah masuk ke wuku berikutnya.'],
            'wuku-lahir' => self::wukuLahir($isi),
            'bulan-kini' => self::bulanKini($kini),
            'bulan' => self::bulan($isi, $kini),
            'bulan-tanggal' => [['tabel' => [['Tahun Jawa', '1 ' . $isi, '15 ' . $isi, 'Hari terakhir'], array_map(static fn(array $b): array => [$b['tahun'] . ' ' . $b['nama'], self::tgl($b['mulai']), self::tgl($b['mulai']->modify('+14 days')), self::tgl($b['akhir'])], self::cariBulan($isi, $kini, 3))]]],
            'bulan-nikah' => self::bulanNikah($kini),
            'tahun-kini' => self::tahunKini($kini),
            'mangsa-kini' => self::mangsaKini($kini),
            'hari-weton', 'pasaran-weton', 'neptu-weton' => self::daftarWeton($jenis, $isi),
            'kalender' => self::kalender($isi),
            'kalender-catatan' => self::kalenderCatatan($isi),
            'mangsa-semua' => [['tabel' => [['Mangsa', 'Mulai', 'Umur', 'Keadaan dan pekerjaan petani'], array_map(static fn(array $m): array => [$m[0], $m[2] . ' ' . BirthArticle::BULAN[$m[1]], $m[3], $m[4]], self::MANGSA)]]],
            'taliwangke' => [['tabel' => [['Tanggal', 'Weton', 'Wuku'], self::hariWuku(self::TALIWANGKE, $kini, 8)]]],
            'samparwangke' => [['tabel' => [['Tanggal', 'Weton', 'Wuku'], self::hariWuku(self::SAMPARWANGKE, $kini, 7)]]],
            'anggarakasih' => [['tabel' => [['Tanggal', 'Tanggal Jawa', 'Wuku'], array_map(static function (DateTimeImmutable $d): array {
                $j = KalenderJawa::get($d);
                return [self::tgl($d), $j['tanggal'] . ' ' . $j['bulan'] . ' ' . $j['tahun'], $j['wuku']];
            }, BirthArticle::wetonBerikutnya('Selasa Kliwon', $kini, 8))]]],
        };
    }

    private static function link(string $teks, string $slug): string
    {
        return "[$teks](/artikel/$slug/)";
    }

    private static function tgl(DateTimeImmutable $d): string
    {
        return $d->format('j') . ' ' . BirthArticle::BULAN[(int) $d->format('n')] . ' ' . $d->format('Y');
    }

    private static function wetonLink(DateTimeImmutable $d): string
    {
        $w = BirthArticle::neptu($d)['weton'];
        return '[' . $w . '](' . BirthArticle::wetonPath($w) . ')';
    }

    /** @return list<DateTimeImmutable> hari Minggu pembuka wuku, mulai dari yang belum selesai pada $dari */
    public static function mulaiWuku(string $wuku, DateTimeImmutable $dari, int $jumlah): array
    {
        $minggu = $dari->modify('-' . $dari->format('w') . ' days');
        $kini = array_search(KalenderJawa::get($minggu)['wuku'], KalenderJawa::WUKU, true);
        $awal = $minggu->modify('+' . (((array_search($wuku, KalenderJawa::WUKU, true) - $kini + 30) % 30) * 7) . ' days');
        return array_map(static fn(int $i): DateTimeImmutable => $awal->modify('+' . $i * 210 . ' days'), range(0, $jumlah - 1));
    }

    private static function wukuKini(DateTimeImmutable $kini): array
    {
        $w = KalenderJawa::get($kini)['wuku'];
        $mulai = self::mulaiWuku($w, $kini, 1)[0];
        $lanjut = KalenderJawa::get($mulai->modify('+7 days'))['wuku'];
        return ['Pekan ini berjalan ' . self::link('Wuku ' . $w, 'wuku-' . strtolower($w)) . ', dari ' . self::tgl($mulai) . ' sampai ' . self::tgl($mulai->modify('+6 days')) . '. Pekan depan giliran ' . self::link('Wuku ' . $lanjut, 'wuku-' . strtolower($lanjut)) . '.'];
    }

    private static function wukuWeton(string $wuku): array
    {
        $mulai = self::mulaiWuku($wuku, new DateTimeImmutable('1998-01-04'), 1)[0];
        $baris = [];
        $nilai = [];
        for ($i = 0; $i < 7; $i++) {
            $n = BirthArticle::neptu($d = $mulai->modify("+$i days"));
            $baris[] = [self::wetonLink($d), (string) $n['totalNeptu']];
            $nilai[$n['weton']] = $n['totalNeptu'];
        }
        $pilih = static fn(int $v): string => implode(' dan ', array_keys($nilai, $v, true));
        return ['Susunan weton di dalam satu wuku selalu sama. Wuku ' . $wuku . ' hanya memuat tujuh weton ini:', ['tabel' => [['Weton', 'Neptu'], $baris]],
            'Neptu terbesar di pekan ini dimiliki ' . $pilih(max($nilai)) . ' (' . max($nilai) . '), sedangkan yang terkecil ' . $pilih(min($nilai)) . ' (' . min($nilai) . '). Klik nama weton untuk membaca wataknya, lalu bandingkan dengan gambaran wukunya.'];
    }

    private static function wukuLahir(string $wuku): array
    {
        $perTahun = [];
        foreach (self::mulaiWuku($wuku, new DateTimeImmutable('1990-01-01'), 37) as $d) {
            if ($d < new DateTimeImmutable('1990-01-01') || $d->modify('+6 days') > new DateTimeImmutable('2010-12-31')) continue;
            $akhir = $d->modify('+6 days');
            $pendek = static fn(DateTimeImmutable $x): string => $x->format('j') . ' ' . BirthArticle::BULAN[(int) $x->format('n')];
            $teks = $d->format('Y') === $akhir->format('Y') ? $pendek($d) . ' - ' . $pendek($akhir) : $pendek($d) . ' - ' . self::tgl($akhir);
            $perTahun[$d->format('Y')][] = '[' . $teks . '](' . BirthArticle::path($d) . ')';
        }
        return ['Kalau tanggal lahirmu ada di salah satu rentang ini, wukumu adalah ' . $wuku . '. Link membuka artikel untuk hari pertamanya.',
            ['tabel' => [['Tahun', 'Tanggal lahir'], array_map(static fn(int|string $y, array $r): array => [(string) $y, implode(', ', $r)], array_keys($perTahun), $perTahun)]]];
    }

    /** @return list<array{mulai: DateTimeImmutable, akhir: DateTimeImmutable, tahun: int, nama: string}> */
    public static function cariBulan(string $bulan, DateTimeImmutable $dari, int $jumlah): array
    {
        $hasil = [];
        $d = $dari->modify('-' . (KalenderJawa::get($dari)['tanggal'] - 1) . ' days');
        while (count($hasil) < $jumlah) {
            $j = KalenderJawa::get($d);
            $lanjut = $d->modify('+29 days');
            if (KalenderJawa::get($lanjut)['tanggal'] !== 1) $lanjut = $lanjut->modify('+1 day');
            if ($j['bulan'] === $bulan) $hasil[] = ['mulai' => $d, 'akhir' => $lanjut->modify('-1 day'), 'tahun' => $j['tahun'], 'nama' => $j['namaTahun']];
            $d = $lanjut;
        }
        return $hasil;
    }

    private static function bulan(string $bulan, DateTimeImmutable $kini): array
    {
        return [['tabel' => [['Tahun Jawa', 'Mulai', 'Berakhir', 'Weton tanggal 1'], array_map(static fn(array $b): array => [$b['tahun'] . ' ' . $b['nama'], self::tgl($b['mulai']), self::tgl($b['akhir']), self::wetonLink($b['mulai'])], self::cariBulan($bulan, $kini, 4))]],
            'Tanggal di atas berlaku untuk siang hari. Menurut hitungan Jawa, bulan baru sudah dimulai pada petang sebelumnya.'];
    }

    private static function bulanKini(DateTimeImmutable $kini): array
    {
        $j = KalenderJawa::get($kini);
        $b = self::cariBulan($j['bulan'], $kini, 1)[0];
        $k = KalenderJawa::get($b['akhir']->modify('+1 day'))['bulan'];
        return ['Hari ini, ' . self::tgl($kini) . ', bertepatan dengan ' . $j['tanggal'] . ' ' . self::linkBulan($j['bulan']) . ' ' . $j['tahun'] . ' tahun ' . $j['namaTahun'] . '. Bulan berikutnya, ' . self::linkBulan($k) . ', dimulai pada ' . self::tgl($b['akhir']->modify('+1 day')) . '.'];
    }

    private static function linkBulan(string $b): string
    {
        return self::link($b, 'bulan-' . str_replace(' ', '-', strtolower($b)));
    }

    private static function bulanNikah(DateTimeImmutable $kini): array
    {
        $semua = [];
        foreach (['Jumadilakhir', 'Rejeb', 'Ruwah', 'Besar'] as $nama) {
            foreach (self::cariBulan($nama, $kini, 2) as $b) {
                $ada = static function (string $w) use ($b): string {
                    $d = BirthArticle::wetonBerikutnya($w, $b['mulai'], 1)[0];
                    return $d <= $b['akhir'] ? self::tgl($d) : 'Tidak ada';
                };
                $semua[$b['mulai']->format('Ymd')] = [self::linkBulan($nama) . ' ' . $b['tahun'], self::tgl($b['mulai']) . ' - ' . self::tgl($b['akhir']), $ada('Selasa Kliwon'), $ada('Jumat Kliwon')];
            }
        }
        ksort($semua);
        return [['tabel' => [['Bulan', 'Rentang tanggal', 'Selasa Kliwon', 'Jumat Kliwon'], array_values($semua)]]];
    }

    private static function tahunKini(DateTimeImmutable $kini): array
    {
        $j = KalenderJawa::get($kini);
        return ['Sekarang berjalan tahun ' . $j['tahun'] . ' Jawa, yaitu tahun ' . $j['namaTahun'] . '. Pergantian tahunnya terjadi setiap 1 ' . self::link('Sura', 'bulan-sura') . '.',
            ['tabel' => [['Tahun Jawa', 'Nama', '1 Sura jatuh pada'], array_map(static fn(array $b): array => [(string) $b['tahun'], $b['nama'], BirthArticle::neptu($b['mulai'])['weton'] . ', ' . self::tgl($b['mulai'])], self::cariBulan('Sura', $kini, 8))]]];
    }

    private static function mangsaKini(DateTimeImmutable $kini): array
    {
        $md = (int) $kini->format('nd');
        $aktif = null;
        foreach (self::MANGSA as $i => $m) {
            $awal = $m[1] * 100 + $m[2];
            if ($awal <= $md && ($aktif === null || $awal > self::MANGSA[$aktif][1] * 100 + self::MANGSA[$aktif][2])) $aktif = $i;
        }
        $aktif ??= 6; // 1 Januari sampai 2 Februari masih Kapitu.
        $lanjut = self::MANGSA[($aktif + 1) % 12];
        return ['Saat ini berjalan mangsa ' . self::MANGSA[$aktif][0] . '. Gambarannya: ' . lcfirst(self::MANGSA[$aktif][4]) . '. Mangsa berikutnya, ' . $lanjut[0] . ', dimulai pada ' . $lanjut[2] . ' ' . BirthArticle::BULAN[$lanjut[1]] . '.'];
    }

    /** Weton yang harinya, pasarannya, atau neptunya sama dengan $isi, urut dari neptu terkecil. */
    private static function daftarWeton(string $jenis, string $isi): array
    {
        $baris = [];
        foreach (ArtikelWatakWeton::DATA as $weton => $_) {
            [$hari, $pasaran] = explode(' ', $weton);
            $n = BirthArticle::neptuWeton($weton);
            if ($isi !== ['hari-weton' => $hari, 'pasaran-weton' => $pasaran, 'neptu-weton' => (string) $n['totalNeptu']][$jenis]) continue;
            $baris[] = ['[' . $weton . '](' . BirthArticle::wetonPath($weton) . ')', str_replace(' ', "\u{A0}", $n['neptuHari'] . ' + ' . $n['neptuPasaran'] . ' = ' . $n['totalNeptu']), ArtikelWatakWeton::get($weton)['ringkas'], $n['totalNeptu']];
        }
        usort($baris, static fn(array $a, array $b): int => $a[3] <=> $b[3]);
        return [['tabel' => [['Weton', 'Neptu', 'Gambaran singkat'], array_map(static fn(array $r): array => array_slice($r, 0, 3), $baris)]]];
    }

    /** @return list<DateTimeImmutable> semua tanggal dalam bulan "2027-01" */
    private static function hariSebulan(string $bulan): array
    {
        $awal = new DateTimeImmutable($bulan . '-01');
        return array_map(static fn(int $i): DateTimeImmutable => $awal->modify("+$i days"), range(0, (int) $awal->format('t') - 1));
    }

    private static function kalender(string $bulan): array
    {
        return [['tabel' => [['Tanggal', 'Weton', 'Neptu', 'Tanggal Jawa', 'Wuku'], array_map(static function (DateTimeImmutable $d): array {
            $j = KalenderJawa::get($d);
            return [$d->format('j'), self::wetonLink($d), (string) BirthArticle::neptu($d)['totalNeptu'], $j['tanggal'] . ' ' . $j['bulan'], $j['wuku']];
        }, self::hariSebulan($bulan))]]];
    }

    private static function kalenderCatatan(string $bulan): array
    {
        $catatan = [];
        foreach (self::hariSebulan($bulan) as $d) {
            $j = KalenderJawa::get($d);
            $w = BirthArticle::neptu($d)['weton'];
            if ($j['tanggal'] === 1) $catatan[] = self::tgl($d) . ': 1 ' . self::linkBulan($j['bulan']) . ' ' . $j['tahun'] . ' ' . $j['namaTahun'] . ', ' . $w;
            if (in_array($w, ['Jumat Kliwon', 'Selasa Kliwon', 'Jumat Legi'], true)) $catatan[] = self::tgl($d) . ': ' . self::wetonLink($d);
            foreach (self::MANGSA as $m) if ([$m[1], $m[2]] === [(int) $d->format('n'), (int) $d->format('j')]) $catatan[] = self::tgl($d) . ': mulai mangsa ' . $m[0] . ', ' . lcfirst($m[4]);
        }
        return [['daftar' => $catatan]];
    }

    private static function hariWuku(array $daftar, DateTimeImmutable $kini, int $jumlah): array
    {
        $hari = [];
        foreach ($daftar as [$wuku, $n]) {
            foreach (self::mulaiWuku($wuku, $kini, 3) as $mulai) {
                $d = $mulai->modify("+$n days");
                if ($d >= $kini) $hari[$d->format('Ymd')] = [self::tgl($d), self::wetonLink($d), $wuku];
            }
        }
        ksort($hari);
        return array_slice(array_values($hari), 0, $jumlah);
    }
}
