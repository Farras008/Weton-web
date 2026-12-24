<?php
declare(strict_types=1);

require_once __DIR__ . '/BacaanDalamData.php';
require_once __DIR__ . '/KalenderJawa.php';
require_once __DIR__ . '/ArticleData.php';
require_once __DIR__ . '/ArtikelHitung.php';
require_once __DIR__ . '/PalSrigati.php';

/** Bab tambahan pada hasil lengkap: benang merah, tanggal Jawa, wuku, pekerjaan, lintasan umur, dan kalender pribadi. */
final class BacaanDalam
{
    private const PASARAN = ['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon'];
    private const NEPTU_PASARAN = [5, 9, 7, 4, 8];
    private const NEPTU_HARI = ['Ahad' => 5, 'Senin' => 4, 'Selasa' => 3, 'Rabu' => 7, 'Kamis' => 8, 'Jumat' => 6, 'Sabtu' => 9];
    private const ARAH = ['U' => 'Utara', 'T' => 'Timur', 'S' => 'Selatan', 'B' => 'Barat', 'G' => 'Tenggara'];
    private const NAMA_HITUNGAN = [
        'hari' => 'watak hari', 'pasaran' => 'watak pasaran', 'weton' => 'watak weton', 'neptu' => 'watak neptu', 'tanggal' => 'tanggal lahir',
        'bintang' => 'perbintangan', 'wuku' => 'wuku', 'bulan' => 'bulan Jawa', 'mangsa' => 'mangsa',
        'tujuh' => 'hitungan tujuh', 'sembilan' => 'hitungan sembilan', 'delapan' => 'hitungan delapan',
    ];

    /**
     * @param DateTimeImmutable $lahir tanggal lahir sebenarnya
     * @param DateTimeImmutable $weton tanggal yang dipakai untuk weton (bergeser satu hari untuk kelahiran malam)
     */
    public static function baca(DateTimeImmutable $lahir, DateTimeImmutable $weton, array $neptu, ?DateTimeImmutable $kini = null): array
    {
        $kini ??= ArtikelHitung::hariIni();
        $hari = $neptu['hari'] === 'Minggu' ? 'Ahad' : $neptu['hari'];
        $pasaran = $neptu['pasaran'];
        $total = (int) $neptu['totalNeptu'];

        try { $jawa = KalenderJawa::get($weton); } catch (InvalidArgumentException) { $jawa = null; }
        $nama = KalenderJawa::wuku($weton);
        $mangsa = BacaanDalamData::MANGSA[self::mangsa($lahir)];
        $perlambang = [
            'tujuh' => self::tujuh($hari, $pasaran),
            'sembilan' => ($total - 1) % 9 + 1,
            'delapan' => ($total - 1) % 8 + 1,
        ];

        return [
            'hari' => $neptu['hari'],
            'pasaran' => $pasaran,
            'lambangHari' => BacaanDalamData::HARI[$hari],
            'lambangPasaran' => BacaanDalamData::PASARAN[$pasaran],
            'jawa' => $jawa,
            'bulan' => $jawa === null ? null : BacaanDalamData::BULAN[$jawa['bulan']],
            'mangsa' => $mangsa,
            'wuku' => self::wuku($nama),
            'perlambang' => [
                ['Hitungan tujuh', 104, BacaanDalamData::PANCASUDA[$perlambang['tujuh']]],
                ['Hitungan sembilan', 106, BacaanDalamData::SEMBILAN[$perlambang['sembilan']]],
                ['Hitungan delapan', 107, BacaanDalamData::DELAPAN[$perlambang['delapan']]],
            ],
            'kerja' => self::kerja($hari, $pasaran),
            'lintasan' => self::lintasan($lahir, $hari, $total, $kini),
            'srigati' => self::srigati($lahir, $total, $kini),
            'waktu' => self::waktu($weton, $hari, $pasaran, $total, $kini, $jawa !== null),
            'benang' => self::benang([
                'hari' => $hari, 'pasaran' => $pasaran, 'weton' => "$hari $pasaran", 'neptu' => $total, 'tanggal' => (int) $lahir->format('j'),
                'bintang' => $total, 'wuku' => $nama, 'bulan' => $jawa['bulan'] ?? null, 'mangsa' => $mangsa[0],
            ] + $perlambang),
        ];
    }

    /** Indeks mangsa 0 (Kasa) sampai 11 (Sada) untuk satu tanggal. */
    public static function mangsa(DateTimeImmutable $d): int
    {
        $md = (int) $d->format('nd');
        $aktif = 6; // 1 Januari sampai 2 Februari masih Kapitu.
        $terbesar = 0;
        foreach (ArtikelHitung::MANGSA as $i => $m) {
            $awal = $m[1] * 100 + $m[2];
            if ($awal <= $md && $awal > $terbesar) [$aktif, $terbesar] = [$i, $awal];
        }
        return $aktif;
    }

    /** No. 104: Jumat 1 sampai Kamis 7, Kliwon 1 sampai Wage 5, dibagi tujuh. */
    public static function tujuh(string $hari, string $pasaran): int
    {
        return (self::neptuKhusus($hari, $pasaran) - 1) % 7 + 1;
    }

    /** Neptu khusus yang dipakai No. 104 dan No. 151. */
    private static function neptuKhusus(string $hari, string $pasaran): int
    {
        return array_search($hari, ['Jumat', 'Sabtu', 'Ahad', 'Senin', 'Selasa', 'Rabu', 'Kamis'], true) + array_search($pasaran, ['Kliwon', 'Legi', 'Pahing', 'Pon', 'Wage'], true) + 2;
    }

    /**
     * Tanggal baik untuk 90 hari ke depan. Untuk menikah pencarian diteruskan sampai 600 hari bila perlu,
     * karena hanya empat bulan Jawa yang dianggap baik.
     *
     * @param string|string[] $naas weton hari naas pemilik hasil (atau kedua calon pengantin), dilewati untuk semua keperluan
     * @param int $batasNikah jumlah hari pencarian tanggal menikah sebelum daftar boleh berhenti
     */
    public static function tanggalBaik(DateTimeImmutable $kini, string|array $naas, int $banyak = 6, int $batasNikah = 90): array
    {
        $naas = (array) $naas;
        $hasil = ['nikah' => [], 'pindah' => [], 'usaha' => []];
        $adaSelasaKliwon = [];
        for ($i = 1; $i <= 600; $i++) {
            $dekat = $i <= 90;
            // Setelah 90 hari, cukup lengkapi daftar nikah bila tanggal pertamanya memang baru ada sesudah itu.
            $awal = $hasil['nikah'][0]['selisih'] ?? null;
            if ($i > $batasNikah && $awal !== null && ($awal <= $batasNikah || $i > $awal + 60)) break;
            $d = $kini->modify("+$i days");
            $j = KalenderJawa::get($d);
            $b = array_search($j['bulan'], KalenderJawa::BULAN, true) + 1;
            $tampil = self::namaWeton($d);
            $w = str_replace('Minggu', 'Ahad', $tampil);
            [$hari, $pasaran] = explode(' ', $w);

            if (in_array($tampil, $naas, true) || self::pantangan($w, $j['wuku'], $b, $j['tanggal']) !== '') continue;
            $kelompok = intdiv($b % 12, 3);
            $rahayu = in_array($hari, BacaanDalamData::RAHAYU[$kelompok], true);
            $baris = static fn(string $catatan): array => ['selisih' => $i, 'tanggal' => self::tgl($d), 'weton' => $tampil, 'jawa' => $j['tanggal'] . ' ' . $j['bulan'] . ' ' . $j['tahun'], 'bulan' => $j['bulan'] . ' ' . $j['tahun'], 'catatan' => $catatan];

            if (in_array($b, BacaanDalamData::BULAN_NIKAH, true) && !in_array($b, BacaanDalamData::BULAN_HINDAR[$j['namaTahun']], true)
                && ($rahayu || in_array($hari, BacaanDalamData::SARJU[$kelompok], true))
                && !in_array($j['tanggal'], array_merge(...array_map(static fn(int $no): array => BacaanDalamData::SANGAR[$no][$b - 1], [29, 30, 31])), true)) {
                $kunci = $j['tahun'] . '-' . $b;
                $adaSelasaKliwon[$kunci] ??= self::bulanMemuat('Selasa Kliwon', $d->modify('-' . ($j['tanggal'] - 1) . ' days'), $j['bulan']);
                if ($adaSelasaKliwon[$kunci]) $hasil['nikah'][] = $baris($rahayu ? 'Hari rahayu, tingkat terbaik' : 'Hari sarju, tingkat sedang');
            }
            if (!$dekat) continue;

            $neptu = self::NEPTU_HARI[$hari] + self::NEPTU_PASARAN[array_search($pasaran, self::PASARAN, true)];
            $enam = BacaanDalamData::PINDAH_ENAM[(self::neptuKhusus($hari, $pasaran) - 1) % 6 + 1] ?? null;
            $empat = BacaanDalamData::PINDAH_EMPAT[$neptu % 4] ?? null;
            if ($enam !== null && $empat !== null && !in_array($w, BacaanDalamData::HINDARI_PERGI, true)) {
                $hasil['pindah'][] = $baris("$enam dan $empat. Hindari pindah ke arah " . BacaanDalamData::PINDAH_HINDAR[$neptu]);
            }
            if (in_array($w, BacaanDalamData::SRI, true)) {
                $hasil['usaha'][] = $baris('Hari Sri' . ($rahayu ? ' dan hari rahayu' : '') . '. Mulai jam ' . BacaanDalamData::JAM_MULAI[$hari]);
            }
        }
        // Ambil yang tersebar merata, supaya tidak menumpuk di pekan pertama.
        return array_map(static function (array $semua) use ($banyak): array {
            $n = count($semua);
            if ($n <= $banyak) return $semua;
            return array_map(static fn(int $i): array => $semua[(int) round($i * ($n - 1) / ($banyak - 1))], range(0, $banyak - 1));
        }, $hasil);
    }

    /** Nama pantangan umum satu hari menurut No. 5, 6, 14, dan 32, atau kosong bila tidak ada. */
    public static function pantangan(string $weton, string $wuku, int $bulan, int $tanggal): string
    {
        return match (true) {
            (BacaanDalamData::TALIWANGKE[$wuku] ?? '') === $weton, BacaanDalamData::TALIWANGKE_BULAN[$bulan - 1] === $weton => 'Taliwangke',
            (BacaanDalamData::SAMPARWANGKE[$wuku] ?? '') === $weton => 'Samparwangke',
            in_array($tanggal, BacaanDalamData::SANGAR[14][$bulan - 1], true) => 'Tanggal sangar',
            default => '',
        };
    }

    /** Taliwangke dan Samparwangke dalam 90 hari ke depan. */
    private static function hariSengkala(DateTimeImmutable $kini): array
    {
        $hasil = [];
        for ($i = 0; $i <= 90; $i++) {
            $d = $kini->modify("+$i days");
            $j = KalenderJawa::get($d);
            $w = self::namaWeton($d);
            $nama = self::pantangan(str_replace('Minggu', 'Ahad', $w), $j['wuku'], array_search($j['bulan'], KalenderJawa::BULAN, true) + 1, 0);
            if ($nama !== '') $hasil[] = [self::tgl($d), $w, $nama];
        }
        return $hasil;
    }

    private static function bulanMemuat(string $weton, DateTimeImmutable $awal, string $bulan): bool
    {
        for ($d = $awal; KalenderJawa::get($d)['bulan'] === $bulan; $d = $d->modify('+1 day')) if (self::namaWeton($d) === $weton) return true;
        return false;
    }

    /** No. 92: neptu tiga pekan berturut-turut dibagi lima. @return array{0: int, 1: int} jumlah dan sisa */
    public static function wiji(string $hari, string $pasaran): array
    {
        $p = array_search($pasaran, self::PASARAN, true);
        $jumlah = 3 * self::NEPTU_HARI[$hari] + self::NEPTU_PASARAN[$p] + self::NEPTU_PASARAN[($p + 2) % 5] + self::NEPTU_PASARAN[($p + 4) % 5];
        return [$jumlah, ($jumlah - 1) % 5 + 1];
    }

    /** No. 155: [arah hidup, arah selamat], berulang tiap empat neptu. */
    public static function arahNeptu(int $total): array
    {
        return [['Timur', 'Selatan'], ['Utara', 'Timur'], ['Selatan', 'Barat'], ['Barat', 'Utara']][($total - 1) % 4];
    }

    private static function wuku(string $nama): array
    {
        $slug = 'wuku-' . strtolower($nama);
        $lambang = $watak = $jaga = [];
        $sedekah = '';
        foreach (ArticleData::find($slug)['sections'] as [$judul, $isi]) {
            foreach ($isi as $blok) {
                if (is_array($blok)) { $lambang = $blok['lambang'] ?? $lambang; continue; }
                $teks = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $blok);
                if (str_starts_with($judul, 'Watak kelahiran')) $watak[] = $teks;
                elseif ($judul === 'Yang perlu dijaga') $jaga[] = $teks;
                elseif (preg_match('/^Sedekah yang disebut dalam kitab: (.+?)\./', $teks, $m)) $sedekah = $m[1];
            }
        }
        return ['nama' => $nama, 'nomor' => array_search($nama, KalenderJawa::WUKU, true) + 1, 'ungkapan' => BacaanDalamData::WUKU[$nama], 'lambang' => $lambang, 'watak' => $watak, 'jaga' => $jaga, 'sedekah' => $sedekah, 'path' => "/artikel/$slug/"];
    }

    private static function kerja(string $hari, string $pasaran): array
    {
        [$jumlah, $sisa] = self::wiji($hari, $pasaran);
        $h = BacaanDalamData::KERJA_HARI[$hari];
        $w = BacaanDalamData::WIJI[$sisa];
        $p = BacaanDalamData::KERJA_PASARAN[$pasaran];

        $suara = array_fill_keys(array_keys(BacaanDalamData::BIDANG), 0);
        $bebas = 0;
        foreach ([$h[1], $w[6], $p[2]] as $bidang) foreach ($bidang as $b) $b === 'bebas' ? $bebas++ : $suara[$b]++;
        arsort($suara);
        $kuat = array_key_first($suara);
        $lain = array_keys(array_filter($suara, static fn(int $n, string $b): bool => $n > 0 && $b !== $kuat, ARRAY_FILTER_USE_BOTH));
        $nama = static fn(string $b): string => BacaanDalamData::BIDANG[$b][0];

        $sebutHari = 'Hitungan hari menyebut ' . self::gabung(array_map($nama, $h[1])) . ', jadi mulailah melihat dari sana. ' . BacaanDalamData::BIDANG[$h[1][0]][1];
        if ($suara[$kuat] >= 2) {
            $teks = 'Tiga hitungan ini memakai cara yang berbeda, dan ' . ($suara[$kuat] === 3 ? 'ketiganya' : 'dua di antaranya') . ' bertemu di bidang ' . $nama($kuat) . '. ' . BacaanDalamData::BIDANG[$kuat][1];
            if ($bebas > 0) $teks .= ' Hitungan yang ketiga menyebut semua pekerjaan cocok untukmu, sehingga pilihanmu tetap terbuka.';
        } elseif ($bebas === 2) {
            $teks = 'Dua dari tiga hitungan menyebut semua pekerjaan cocok untukmu. Hari lahirmu yang kemudian menjadi penunjuk arah. ' . $sebutHari;
            $lain = [];
        } else {
            $teks = 'Tiga hitungan ini menunjuk arah yang berlainan. ' . $sebutHari . ($bebas === 1 ? ' Satu hitungan lain menyebut semua pekerjaan cocok untukmu, sehingga pilihanmu tetap terbuka.' : '');
            $lain = array_values(array_diff(array_merge([$kuat], $lain), $h[1]));
        }
        if ($lain !== []) $teks .= ' Bidang ' . self::gabung(array_map($nama, $lain)) . ' juga ikut disebut, dan bisa menjadi pekerjaan kedua atau cara baru menjalankan bidang utamamu.';

        return ['hari' => $h, 'wiji' => $w, 'jumlah' => $jumlah, 'sisa' => $jumlah % 5, 'pasaran' => $p, 'simpulan' => $teks];
    }

    /** Pal Srigati: arti nilai sekarang, perbandingan dengan masa sebelum dan sesudahnya, puncak, dan seluruh lintasan. */
    private static function srigati(DateTimeImmutable $lahir, int $total, DateTimeImmutable $kini): array
    {
        $tahun = (int) $lahir->format('Y');
        $kunci = PalSrigati::getPeriodKeyForDateOfBirth($lahir, $kini);
        $baris = [];
        for ($k = 6, $akhir = min(108, max(60, $kunci + 12)); $k <= $akhir; $k += 6) {
            $nilai = PalSrigati::getValue($total, $k);
            $baris[$k] = ['usia' => $k - 6 . '–' . $k, 'tahun' => $tahun + $k - 6 . '–' . ($tahun + $k), 'nilai' => $nilai, 'nama' => BacaanDalamData::SRIGATI[$nilai][0], 'aktif' => $k === $kunci];
        }
        $ini = $baris[$kunci];
        $gambar = static fn(int $n): string => BacaanDalamData::SRIGATI[$n][1];
        // Saran mengikuti umur: anak dalam asuhan, orang dewasa, dan orang tua di atas 60 tahun.
        $umur = $kunci <= 18 ? 0 : ($kunci <= 60 ? 1 : 2);
        $pilih = static fn(string $anak, string $dewasa, string $tua): string => [$anak, $dewasa, $tua][$umur];

        $dulu = null;
        if (isset($baris[$kunci - 6])) {
            $n = $baris[$kunci - 6]['nilai'];
            $dulu = match (true) {
                $n > $ini['nilai'] => "Enam tahun sebelumnya nilaimu $n, digambarkan sebagai {$gambar($n)}. Sekarang angkanya turun ke {$ini['nilai']}. Kalau masa ini terasa lebih berat daripada yang lalu, hitungan ini membacanya sebagai pergantian musim.",
                $n < $ini['nilai'] => "Enam tahun sebelumnya nilaimu $n, digambarkan sebagai {$gambar($n)}. Sekarang angkanya naik ke {$ini['nilai']}, jadi jalan rezekimu dibaca lebih longgar daripada masa yang lalu.",
                default => "Enam tahun sebelumnya nilaimu juga $n. Masa sekarang dibaca sebagai kelanjutan, dengan irama yang sudah kamu kenal.",
            };
        }

        $nanti = null;
        if (isset($baris[$kunci + 6])) {
            $n = $baris[$kunci + 6]['nilai'];
            $selisih = $n - $ini['nilai'];
            $nanti = $baris[$kunci + 6] + ['mulai' => self::tgl($lahir->modify("+$kunci years")), 'teks' => match (true) {
                $selisih >= 3 => "Nilainya naik jauh, dari {$ini['nilai']} ke $n. Gambarannya berpindah dari {$gambar($ini['nilai'])} ke {$gambar($n)}. " . $pilih('Sisa masa sekarang baik dipakai untuk belajar dan mengenali bakat.', 'Sisa masa sekarang baik dipakai untuk bersiap: rapikan utang, tambah keterampilan, dan rawat kenalan, supaya kamu siap ketika pintunya terbuka.', 'Sisa masa sekarang baik dipakai untuk menjaga kesehatan, supaya kelonggaran itu bisa dinikmati.'),
                $selisih > 0 => "Nilainya naik dari {$ini['nilai']} ke $n, dari {$gambar($ini['nilai'])} ke {$gambar($n)}. Perubahannya pelan, jadi teruskan kebiasaan baik yang sudah berjalan" . $pilih('.', ' dan jangan buru-buru menambah beban.', ' dan biarkan orang yang lebih muda membantu.'),
                $selisih === 0 => "Nilainya tetap $n, masih digambarkan sebagai {$gambar($n)}. Kebiasaan yang kamu bangun sekarang akan ikut terbawa selama enam tahun lagi, jadi pilih yang baik.",
                $selisih > -3 => "Nilainya turun sedikit, dari {$ini['nilai']} ke $n, dari {$gambar($ini['nilai'])} ke {$gambar($n)}. " . $pilih('Membiasakan menabung sejak kecil akan sangat membantu.', 'Mulai kurangi pengeluaran yang tidak perlu sebelum masa itu datang.', 'Sederhanakan kebutuhan pelan-pelan, dan bicarakan dengan keluarga terdekat.'),
                default => "Nilainya turun jauh, dari {$ini['nilai']} ke $n. Gambarannya berpindah dari {$gambar($ini['nilai'])} ke {$gambar($n)}. " . $pilih('Keluarga bisa menyiapkan tabungan sekolah selagi lapang.', 'Simpan hasil masa sekarang selagi lapang, karena masa berikutnya meminta hidup yang lebih sederhana.', 'Simpan sebagian untuk kesehatan selagi lapang, dan jangan sungkan menerima bantuan anak cucu.'),
            }];
        }

        // Puncak dan titik terendah hanya dicari pada masa yang belum dilewati.
        $sisa = array_filter($baris, static fn(int $k): bool => $k > $kunci, ARRAY_FILTER_USE_KEY);
        $puncak = null;
        if (count($sisa) > 1) {
            $tinggi = max(array_column($sisa, 'nilai'));
            $rendah = min(array_column($sisa, 'nilai'));
            $masa = static fn(int $n): string => self::gabung(array_map(static fn(array $b): string => "umur {$b['usia']} ({$b['tahun']})", array_values(array_filter($sisa, static fn(array $b): bool => $b['nilai'] === $n))));
            $pertama = array_values(array_filter($sisa, static fn(array $b): bool => $b['nilai'] === $tinggi))[0];
            $puncak = $pertama + ['teks' => match (true) {
                $ini['nilai'] > $tinggi => "Masa sekarang adalah nilai tertinggimu sampai umur " . array_key_last($baris) . ". Sesudahnya, nilai terbaik adalah $tinggi, yang jatuh pada {$masa($tinggi)}." . $pilih(' Kebiasaan baik dari masa ini akan menjadi bekal sampai dewasa.', ' Karena itu, hasil yang kamu simpan sekarang akan sangat berarti nanti.', ' Nikmati kelonggaran ini bersama keluarga.'),
                $tinggi === $rendah => "Semua masa di depanmu bernilai $tinggi, digambarkan sebagai {$gambar($tinggi)}. Perjalanan rezekimu dibaca rata, tanpa lonjakan.",
                default => "Nilai tertinggi yang menunggumu adalah $tinggi, digambarkan sebagai {$gambar($tinggi)}. Nilai itu jatuh pada {$masa($tinggi)}. " . $pilih('Yang dipelajari sejak sekarang akan terpakai ketika masa itu tiba.', 'Rencana besar yang butuh modal dan bantuan banyak orang bisa kamu arahkan ke masa itu.', 'Masa itu baik untuk mengumpulkan keluarga dan membagikan yang kamu punya.'),
            }, 'jaga' => $tinggi === $rendah ? null : "Nilai terendahnya $rendah, yang jatuh pada {$masa($rendah)}. " . $pilih('Kebiasaan hidup sederhana akan membuatnya lebih ringan.', 'Siapkan cadangan sebelum masa itu datang, supaya kamu bisa menjalaninya dengan tenang.', 'Bicarakan kebutuhanmu dengan keluarga sebelum masa itu datang.')];
        }

        return [
            'neptu' => $total, 'usia' => max(0, (int) $lahir->diff($kini)->format('%r%y')), 'ini' => $ini, 'arti' => BacaanDalamData::SRIGATI[$ini['nilai']],
            'sampai' => self::tgl($lahir->modify("+$kunci years")), 'umur' => $umur, 'dulu' => $dulu, 'nanti' => $nanti, 'puncak' => $puncak, 'baris' => array_slice(array_values($baris), -10),
        ];
    }

    /** Pal Yama dan Pal Iladuni per dua belas tahun, dipadukan dengan nilai Pal Srigati per enam tahun. */
    private static function lintasan(DateTimeImmutable $lahir, string $hari, int $total, DateTimeImmutable $kini): array
    {
        $tahun = (int) $lahir->format('Y');
        $usia = (int) $lahir->diff($kini)->format('%r%y');
        $aktif = $usia < 0 ? 0 : PalSrigati::getPeriodKeyForDateOfBirth($lahir, $kini) / 6 - 1;
        $aktif = intdiv((int) $aktif, 2);
        $baris = [];
        $muncul = [];
        $campur = ['Kabar baik dan pekerjaan rumah datang berdampingan.', 'Ambil bagian yang baik, dan jalani sisanya dengan lebih pelan.', 'Dua tanda yang berbeda ini berarti hasilnya banyak bergantung pada caramu mengaturnya.'];
        for ($i = 0, $akhir = min(6, max(4, $aktif + 1)); $i <= $akhir; $i++) {
            $yama = BacaanDalamData::YAMA[$total][$i % 5];
            $baik = in_array($yama, ['sa', 'pa'], true);
            $ila = BacaanDalamData::ARTI_ILADUNI[BacaanDalamData::ILADUNI[$hari][$i % 5]];
            $srigati = [PalSrigati::getValue($total, $i * 12 + 6), PalSrigati::getValue($total, $i * 12 + 12)];
            $jumlah = ($baik ? 1 : 0) + ($ila[2] ? 1 : 0);

            $golongan = $baik ? 'baik' : 'kurang baik';
            if ($i === 0) {
                $teks = "Untuk masa kecilmu, Pal Iladuni memberi tanda {$ila[0]} ({$ila[1]}) dan Pal Yama jatuh pada huruf $yama yang digolongkan $golongan. Pada umur ini pal dibaca lewat keadaan keluarga yang mengasuhmu. Tanyakan kepada orang tua bagaimana keadaan rumah pada tahun-tahun itu, lalu cocokkan sendiri ceritanya.";
            } else {
                $bacaan = array_slice($ila, 3);
                $muncul[$ila[0]] = ($muncul[$ila[0]] ?? -1) + 1;
                $teks = $bacaan[$muncul[$ila[0]] % count($bacaan)] . ' ' . ($ila[2] === $baik
                    ? "Pal Yama menguatkan bacaan itu dengan huruf $yama yang digolongkan $golongan."
                    : "Pal Yama berkata lain, karena jatuh pada huruf $yama yang digolongkan $golongan. " . $campur[$i % 3]);
            }
            if ($i > 0 && $i === $aktif) {
                $teks .= ' ' . match (true) {
                    $srigati[1] > $srigati[0] => "Nilai rezeki Pal Srigati naik dari {$srigati[0]} ke {$srigati[1]} pada paruh kedua, sehingga hasilnya lebih terasa di akhir masa ini.",
                    $srigati[1] < $srigati[0] => "Nilai rezeki Pal Srigati turun dari {$srigati[0]} ke {$srigati[1]} pada paruh kedua, sehingga paruh pertamanya baik untuk menyimpan.",
                    default => "Nilai rezeki Pal Srigati tetap {$srigati[0]} sepanjang masa ini, jadi perubahannya lebih banyak datang dari usahamu sendiri.",
                };
            }
            $baris[] = [
                'usia' => $i * 12 . ' sampai ' . ($i + 1) * 12, 'tahun' => $tahun + $i * 12 . ' sampai ' . ($tahun + ($i + 1) * 12),
                'yama' => [$yama, $baik], 'iladuni' => $ila, 'srigati' => $srigati, 'nada' => ['jaga', 'campur', 'terang'][$jumlah],
                'label' => ['Perlu dijaga', 'Campuran', 'Terang'][$jumlah], 'tahap' => BacaanDalamData::TAHAP[$i], 'teks' => $teks, 'aktif' => $i === $aktif,
            ];
        }
        return $baris;
    }

    private static function waktu(DateTimeImmutable $weton, string $hari, string $pasaran, int $total, DateTimeImmutable $kini, bool $asapon): array
    {
        $p = array_search($pasaran, self::PASARAN, true);
        $arah = static fn(string $kode): array => array_map(static fn(string $k): string => self::ARAH[$k], str_split($kode));
        [$hidup, $selamat] = self::arahNeptu($total);
        [$sri, $sadana] = $arah(BacaanDalamData::SRI_SADANA[$hari][$p]);
        $berhasil = $arah(BacaanDalamData::BERHASIL[$hari][$p]);

        // Tiap hitungan memberi satu suara untuk tiap arah yang dianggapnya baik.
        $hitungan = [
            ['Hidup dan selamat', 155, [$hidup, $selamat], 'dipilih saat bepergian mencari sandang dan pangan'],
            ['Sri dan Sadana', 160, [$sri, $sadana], 'dipilih saat berdagang atau mencari kesembuhan'],
            ['Arah keberhasilan', 161, $berhasil, 'dipilih saat mempunyai keperluan apa pun'],
            ['Hari yang hidup', 154, BacaanDalamData::HARI_HIDUP[$hari], 'dipilih saat mencari mata pencaharian'],
        ];
        $suara = array_count_values(array_merge(...array_map(static fn(array $h): array => array_values(array_unique($h[2])), $hitungan)));
        $tertinggi = max($suara);

        $umur = (int) $weton->diff($kini)->format('%r%a');
        $berikut = static function (DateTimeImmutable $awal, int $putaran, int $jumlah) use ($kini): array {
            $lewat = (int) $awal->diff($kini)->format('%r%a');
            $k = max(1, (int) ceil($lewat / $putaran));
            return array_map(static fn(int $i): DateTimeImmutable => $awal->modify('+' . ($k + $i) * $putaran . ' days'), range(0, $jumlah - 1));
        };
        $naas = $weton->modify('+2 days');

        return [
            'umur' => max(0, $umur), 'selapan' => max(0, intdiv($umur, 35)), 'pawukon' => max(0, intdiv($umur, 210)), 'windu' => max(0, intdiv($umur, 2835)),
            'weton' => array_map(static fn(DateTimeImmutable $d): array => [self::tgl($d), self::jawa($d)], $berikut($weton, 35, 4)),
            'naas' => ['weton' => self::namaWeton($naas), 'tanggal' => array_map([self::class, 'tgl'], $berikut($naas, 35, 3))],
            'pawukonBerikut' => self::tgl($berikut($weton, 210, 1)[0]),
            'winduBerikut' => $asapon ? self::tgl($berikut($weton, 2835, 1)[0]) : null,
            'jam' => BacaanDalamData::JAM[$hari], 'saat' => BacaanDalamData::SAAT[$hari], 'mulai' => BacaanDalamData::JAM_MULAI[$hari],
            'baik' => $baik = self::tanggalBaik($kini, self::namaWeton($naas)), 'nikahDekat' => ($baik['nikah'][0]['selisih'] ?? 0) <= 90, 'sengkala' => self::hariSengkala($kini),
            'arah' => $hitungan, 'suara' => $suara, 'terkuat' => array_keys($suara, $tertinggi, true), 'jumlahTerkuat' => $tertinggi,
        ];
    }

    private static function benang(array $sumber): array
    {
        $disebut = [];
        $dibaca = 0;
        foreach ($sumber as $jenis => $kunci) {
            if ($kunci === null || !isset(BacaanDalamData::TANDA[$jenis][$kunci])) continue;
            $dibaca++;
            foreach (array_filter(explode(' ', BacaanDalamData::TANDA[$jenis][$kunci])) as $sifat) $disebut[$sifat][] = self::NAMA_HITUNGAN[$jenis];
        }
        $pilih = static function (array $daftar, int $banyak) use ($disebut): array {
            $ada = array_filter(array_map(static fn(string $s): array => $disebut[$s] ?? [], array_combine(array_keys($daftar), array_keys($daftar))));
            uasort($ada, static fn(array $a, array $b): int => count($b) <=> count($a));
            if (count(reset($ada) ?: []) > 1) $ada = array_filter($ada, static fn(array $a): bool => count($a) > 1);
            $hasil = [];
            foreach (array_slice($ada, 0, $banyak, true) as $sifat => $asal) $hasil[] = ['kunci' => $sifat, 'isi' => $daftar[$sifat], 'asal' => $asal];
            return $hasil;
        };
        return ['dibaca' => $dibaca, 'kuat' => $pilih(BacaanDalamData::KEKUATAN, 3), 'jaga' => $pilih(BacaanDalamData::JAGA, 2)];
    }

    public static function gabung(array $kata): string
    {
        $akhir = array_pop($kata);
        return $kata === [] ? (string) $akhir : implode(', ', $kata) . (count($kata) > 1 ? ', dan ' : ' dan ') . $akhir;
    }

    private static function namaWeton(DateTimeImmutable $d): string
    {
        $w = BirthArticle::neptu($d);
        return $w['hari'] . ' ' . $w['pasaran'];
    }

    private static function tgl(DateTimeImmutable $d): string
    {
        return $d->format('j') . ' ' . BirthArticle::BULAN[(int) $d->format('n')] . ' ' . $d->format('Y');
    }

    private static function jawa(DateTimeImmutable $d): string
    {
        $j = KalenderJawa::get($d);
        return $j['tanggal'] . ' ' . $j['bulan'] . ' ' . $j['tahun'] . ', wuku ' . $j['wuku'];
    }
}
