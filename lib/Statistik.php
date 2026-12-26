<?php
declare(strict_types=1);

/**
 * Penghitung kunjungan milik sendiri, tanpa cookie pengunjung dan tanpa layanan luar.
 *
 * Peristiwa hari ini ditulis ke data/statistik/TANGGAL.log. Pengunjung dikenali lewat kode acak
 * dari alamat IP dan browser yang dicampur garam harian; alamat IP-nya sendiri tidak ditulis.
 * Setelah hari berganti, log diringkas menjadi angka lalu log dan garamnya dihapus.
 */
final class Statistik
{
    public const HALAMAN = [
        'home' => 'Home', 'cek-weton' => 'Cek Weton', 'cek-jodoh' => 'Cek Jodoh', 'kalender' => 'Kalender',
        'daftar-artikel' => 'Daftar artikel', 'artikel' => 'Artikel', 'hasil' => 'Hasil berbayar', 'lain' => 'Halaman lain',
    ];
    /** buka: membuka halaman; isi: pratinjau tampil; bayar: menekan tombol bayar; lunas: hasil berbayar terbuka. */
    private const PERISTIWA = ['buka', 'isi', 'bayar', 'lunas'];
    private const BATAS_LOG = 30_000_000;
    /** sha256 dari kunci acak 128 bit. Bisa diganti lewat STATISTIK_KUNCI_SHA256 di .env. */
    private const KUNCI = '99f9c92923f4129187558060429023c06cbcfddab4b6cc89d8053726e70c1f92';
    /** sha256 kunci kedua yang hanya bisa membaca ringkasan kemarin, dipakai pengirim WhatsApp tiap pagi. */
    private const KUNCI_RINGKASAN = '40a61b201c1cdc0506272fb68d8c9b6d865e96c21fa0c55c597a0a267d7e79d2';

    public static string $folder = __DIR__ . '/../data/statistik';

    public static function kunciCocok(?string $kunci): bool
    {
        $sah = function_exists('app_config') ? (string) app_config('STATISTIK_KUNCI_SHA256', self::KUNCI) : self::KUNCI;
        return is_string($kunci) && $kunci !== '' && hash_equals($sah, hash('sha256', $kunci));
    }

    public static function kunciRingkasanCocok(?string $kunci): bool
    {
        return is_string($kunci) && $kunci !== '' && hash_equals(self::KUNCI_RINGKASAN, hash('sha256', $kunci));
    }

    public static function robot(string $browser): bool
    {
        return $browser === '' || preg_match('~bot|crawl|spider|slurp|headless|lighthouse|externalhit|preview|monitor|curl|wget|python|java/|go-http|okhttp~i', $browser) === 1;
    }

    /** @return array{0: string, 1: string} kelompok halaman dan alamat artikelnya */
    public static function halaman(string $alamat): array
    {
        if (preg_match('~^/artikel/([a-z0-9-]{1,120})/?$~D', $alamat, $m)) return ['artikel', $m[1]];
        return [match (true) {
            $alamat === '/' || $alamat === '/index.php' => 'home',
            $alamat === '/cek-weton.php' => 'cek-weton',
            $alamat === '/cek-kecocokan-jodoh.php' => 'cek-jodoh',
            $alamat === '/payment/kasera-result.php' => 'hasil',
            str_starts_with($alamat, '/kalender') => 'kalender',
            $alamat === '/artikel/' || $alamat === '/artikel' => 'daftar-artikel',
            default => 'lain',
        }, ''];
    }

    /** @param array{j?: mixed, p?: mixed, k?: mixed} $kirim */
    public static function catat(array $kirim, string $ip, string $browser, DateTimeImmutable $kini): bool
    {
        $teks = static fn(string $k): string => is_string($kirim[$k] ?? null) ? substr($kirim[$k], 0, 200) : '';
        if (!in_array($teks('j'), self::PERISTIWA, true) || self::robot($browser)) return false;
        $produk = in_array($teks('k'), ['weton', 'jodoh'], true) ? $teks('k') : '';
        if ($teks('j') !== 'buka' && $produk === '') return false;
        if (!is_dir(self::$folder) && !@mkdir(self::$folder, 0750, true) && !is_dir(self::$folder)) return false;

        $hari = $kini->format('Y-m-d');
        $log = self::$folder . "/$hari.log";
        if (is_file($log)) { if (filesize($log) > self::BATAS_LOG) return false; } else self::rapikan($hari);
        [$kelompok, $slug] = self::halaman($teks('p'));
        $id = substr(hash_hmac('sha256', $ip . '|' . $browser, self::garam($hari)), 0, 16);
        $baris = implode("\t", [$id, $teks('j'), $kelompok, $slug, $produk]) . "\n";
        return @file_put_contents($log, $baris, FILE_APPEND | LOCK_EX) !== false;
    }

    private static function garam(string $hari): string
    {
        $berkas = self::$folder . "/$hari.garam";
        $h = fopen($berkas, 'c+');
        if ($h === false) throw new RuntimeException('Folder statistik tidak bisa ditulis.');
        flock($h, LOCK_EX);
        $isi = (string) stream_get_contents($h);
        if ($isi === '') { $isi = bin2hex(random_bytes(32)); fwrite($h, $isi); fflush($h); }
        flock($h, LOCK_UN);
        fclose($h);
        return $isi;
    }

    /** Meringkas log hari-hari yang sudah lewat, lalu menghapus log dan garamnya. */
    public static function rapikan(string $hariIni): void
    {
        $kunci = @fopen(self::$folder . '/rapikan.lock', 'c');
        if ($kunci === false) return;
        if (flock($kunci, LOCK_EX | LOCK_NB)) {
            foreach (glob(self::$folder . '/*.log') ?: [] as $log) {
                $hari = basename($log, '.log');
                if ($hari >= $hariIni) continue;
                $tujuan = self::$folder . "/$hari.json";
                if (@file_put_contents("$tujuan.baru", json_encode(self::ringkas($log), JSON_THROW_ON_ERROR)) === false || !rename("$tujuan.baru", $tujuan)) continue;
                @unlink($log);
                @unlink(self::$folder . "/$hari.garam");
            }
            flock($kunci, LOCK_UN);
        }
        fclose($kunci);
    }

    public static function kosong(): array
    {
        return ['orang' => 0, 'buka' => 0, 'isi' => 0, 'bayar' => 0, 'lunas' => 0, 'halaman' => [], 'artikel' => [], 'produk' => ['weton' => ['isi' => 0, 'bayar' => 0, 'lunas' => 0], 'jodoh' => ['isi' => 0, 'bayar' => 0, 'lunas' => 0]]];
    }

    /** Satu orang dihitung sekali per hari untuk tiap langkah. */
    private static function ringkas(string $log): array
    {
        $orang = $halaman = $artikel = [];
        $hasil = self::kosong();
        $h = @fopen($log, 'r');
        if ($h === false) return $hasil;
        while (($baris = fgets($h)) !== false) {
            $b = explode("\t", rtrim($baris, "\n"));
            if (count($b) !== 5) continue;
            [$id, $peristiwa, $kelompok, $slug, $produk] = $b;
            $orang[$id] ??= [];
            if ($peristiwa === 'buka') {
                $hasil['buka']++;
                $halaman[$kelompok][$id] = true;
                if ($slug !== '') $artikel[$slug][$id] = true;
            } else $orang[$id][$peristiwa][$produk] = true;
        }
        fclose($h);
        $hasil['orang'] = count($orang);
        foreach ($orang as $o) {
            foreach ($o as $langkah => $produk) {
                $hasil[$langkah]++;
                foreach ($produk as $p => $_) $hasil['produk'][$p][$langkah]++;
            }
        }
        $hasil['halaman'] = array_map('count', $halaman);
        $artikel = array_map('count', $artikel);
        arsort($artikel);
        $hasil['artikel'] = array_slice($artikel, 0, 60, true);
        return $hasil;
    }

    /** @return array<string, array|null> ringkasan per hari, dari yang lama; null kalau hari itu belum dihitung */
    public static function baca(DateTimeImmutable $kini, int $banyakHari): array
    {
        if (is_dir(self::$folder)) self::rapikan($kini->format('Y-m-d'));
        $hasil = [];
        for ($i = $banyakHari - 1; $i >= 0; $i--) {
            $hari = $kini->modify("-$i days")->format('Y-m-d');
            $json = self::$folder . "/$hari.json";
            $log = self::$folder . "/$hari.log";
            $data = is_file($json) ? json_decode((string) file_get_contents($json), true) : (is_file($log) ? self::ringkas($log) : null);
            $hasil[$hari] = is_array($data) ? array_replace(self::kosong(), $data) : null;
        }
        return $hasil;
    }

    /** Menjumlahkan beberapa hari menjadi satu ringkasan. */
    public static function jumlah(array $perHari): array
    {
        $tambah = static function (array $a, array $b) use (&$tambah): array {
            foreach ($b as $k => $v) $a[$k] = is_array($v) ? $tambah($a[$k] ?? [], $v) : ($a[$k] ?? 0) + $v;
            return $a;
        };
        $semua = self::kosong();
        foreach ($perHari as $hari) if ($hari !== null) $semua = $tambah($semua, $hari);
        arsort($semua['halaman']);
        arsort($semua['artikel']);
        return $semua;
    }

    /**
     * Pembayaran lunas dari basis data, angka yang paling bisa dipercaya untuk uang masuk.
     * @return array{perHari: array<string, int>, uang: int, weton: int, jodoh: int, lunas: int}
     */
    public static function pembayaran(PDO $db, DateTimeImmutable $kini, int $banyakHari): array
    {
        return self::pembayaranAntara($db, $kini->setTime(0, 0)->modify('-' . ($banyakHari - 1) . ' days'), $kini->setTime(0, 0)->modify('+1 day'));
    }

    /** Pembayaran sejak $awal sampai sebelum $akhir. */
    public static function pembayaranAntara(PDO $db, DateTimeImmutable $awal, DateTimeImmutable $akhir): array
    {
        $s = $db->prepare("SELECT merchant_order_id, amount, UNIX_TIMESTAMP(paid_at) AS lunas FROM payments WHERE status = 'PAID' AND paid_at >= FROM_UNIXTIME(?) AND paid_at < FROM_UNIXTIME(?)");
        $s->execute([$awal->getTimestamp(), $akhir->getTimestamp()]);
        return self::rangkumBayar($s->fetchAll(PDO::FETCH_ASSOC), $awal->getTimezone());
    }

    /**
     * Laporan harian sebagai teks untuk dikirim lewat WhatsApp: uang, pengunjung, dan artikel.
     * Baris pertama dipakai pengirimnya untuk memastikan laporan terbaca, jadi jangan diubah.
     */
    public static function pesan(DateTimeImmutable $hari, string $jam, ?array $bayar, ?int $saldo, ?array $hitung): string
    {
        $angka = static fn(int $n): string => number_format($n, 0, ',', '.');
        $nama = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][(int) $hari->format('w')];
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][(int) $hari->format('n') - 1];
        $h = $hitung ?? self::kosong();
        $baris = [
            'Laporan weton.online', "$nama " . $hari->format('j') . " $bulan " . $hari->format('Y') . ", sampai jam $jam WIB",
            '', '*Uang*', 'Uang masuk: ' . ($bayar === null ? 'belum terbaca' : 'Rp' . $angka($bayar['uang']) . ' (' . $angka($bayar['lunas']) . ' pembayaran)'),
        ];
        if ($saldo !== null) $baris[] = 'Saldo total: Rp' . $angka($saldo);
        array_push($baris, '', '*Pengunjung*', 'Orang datang: ' . $angka($h['orang']), 'Halaman dibuka: ' . $angka($h['buka']), 'Mengisi tanggal lahir: ' . $angka($h['isi']),
            'Menekan bayar: ' . $angka($h['bayar']), 'Selesai bayar: ' . ($bayar === null ? 'belum terbaca' : $angka($bayar['lunas'])), '', '*Artikel*');
        arsort($h['artikel']);
        if ($h['artikel'] === []) $baris[] = 'Belum ada artikel yang dibuka';
        else {
            $baris[] = 'Pembaca artikel: ' . $angka($h['halaman']['artikel'] ?? 0) . ' orang';
            $n = 0;
            foreach (array_slice($h['artikel'], 0, 5, true) as $slug => $orang) $baris[] = ++$n . '. ' . ucwords(str_replace('-', ' ', (string) $slug)) . ' (' . $angka($orang) . ' orang)';
        }
        return implode("\n", $baris) . "\n";
    }

    public static function rangkumBayar(array $pesanan, DateTimeZone $zona): array
    {
        $hasil = ['perHari' => [], 'uang' => 0, 'weton' => 0, 'jodoh' => 0, 'lunas' => 0];
        foreach ($pesanan as $p) {
            $hari = (new DateTimeImmutable('@' . (int) $p['lunas']))->setTimezone($zona)->format('Y-m-d');
            $hasil['perHari'][$hari] = ($hasil['perHari'][$hari] ?? 0) + 1;
            $hasil['uang'] += (int) $p['amount'];
            $hasil['lunas']++;
            $hasil[str_starts_with((string) $p['merchant_order_id'], 'JODOH-') ? 'jodoh' : 'weton']++;
        }
        return $hasil;
    }
}
