<?php
declare(strict_types=1);

require_once __DIR__ . '/ServiceReading.php';
require_once __DIR__ . '/BacaanJodohData.php';

/** Pembacaan lengkap untuk dua calon pengantin: tujuh hitungan kitab, watak, rezeki bersama, dan tanggal akad. */
final class BacaanJodoh
{
    private const HARI = ['Ahad', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    public const NAMA_NILAI = ['Perlu dijaga', 'Campuran', 'Baik'];

    /** Pembacaan pasangan hanya untuk usia ini ke atas. */
    public const USIA = 17;
    /** Batas usia menikah menurut UU No. 16 Tahun 2019. */
    public const USIA_NIKAH = 19;

    /** Tanggal lahir yang sah: ada di kalender, sejak tahun 1900, dan sudah cukup umur. */
    public static function tanggalLahir(string $tanggal, string $waktu, string $pihak = 'pasangan'): DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);
        if (!$d || $d->format('Y-m-d') !== $tanggal || (int) substr($tanggal, 0, 4) < 1900) throw new InvalidArgumentException("Tanggal lahir $pihak tidak valid.");
        if ($tanggal > ArtikelHitung::hariIni()->format('Y-m-d')) throw new InvalidArgumentException("Tanggal lahir $pihak belum terjadi.");
        if ($d->modify('+' . self::USIA . ' years') > ArtikelHitung::hariIni()) throw new InvalidArgumentException('Pembacaan pasangan tersedia untuk usia ' . self::USIA . " tahun ke atas. Periksa lagi tanggal lahir $pihak.");
        if (!in_array($waktu, ['siang', 'malam'], true)) throw new InvalidArgumentException("Pilih waktu kelahiran $pihak.");
        return $d;
    }

    /** Bagian gratis: weton dan neptu berdua. */
    public static function ringkas(DateTimeImmutable $lahir, string $waktu): array
    {
        $d = $waktu === 'malam' ? $lahir->modify('+1 day') : $lahir;
        return hitungNeptu(Hari::get($d->format('Y-m-d')), Pasaran::get($d->format('Y-m-d')));
    }

    /** Banyaknya hitungan yang akan muncul, untuk disebut sebelum pengunjung membayar. */
    public static function banyakHitungan(array $pria, array $wanita): int
    {
        $lama = min(array_map(static fn(array $o): string => ($o[1] === 'malam' ? $o[0]->modify('+1 day') : $o[0])->format('Y-m-d'), [$pria, $wanita])) < '1936-03-24';
        $jumlah = self::ringkas(...$pria)['totalNeptu'] + self::ringkas(...$wanita)['totalNeptu'];
        return 7 - ($jumlah % 10 === 0 ? 1 : 0) - ($lama ? 2 : 0);
    }

    /**
     * @param array{0: DateTimeImmutable, 1: string} $pria tanggal lahir dan waktu (siang atau malam)
     * @param array{0: DateTimeImmutable, 1: string} $wanita
     */
    public static function baca(array $pria, array $wanita, ?DateTimeImmutable $kini = null): array
    {
        $kini ??= ArtikelHitung::hariIni();
        $orang = [];
        foreach (['pria' => $pria, 'wanita' => $wanita] as $peran => [$lahir, $waktu]) {
            $weton = $waktu === 'malam' ? $lahir->modify('+1 day') : $lahir;
            $neptu = self::ringkas($lahir, $waktu);
            $orang[$peran] = ['lahir' => $lahir, 'waktu' => $waktu, 'neptu' => $neptu, 'hari' => str_replace('Minggu', 'Ahad', $neptu['hari']), 'dalam' => BacaanDalam::baca($lahir, $weton, $neptu, $kini), 'arah' => ArahKejayaanData::untukNeptu($neptu['totalNeptu'])['arah']];
        }
        [$p, $w] = [$orang['pria'], $orang['wanita']];
        $hitungan = self::hitungan($p, $w);
        $nilai = array_count_values(array_column($hitungan, 'nilai')) + [0, 0, 0];

        return $orang + [
            'jumlah' => $p['neptu']['totalNeptu'] + $w['neptu']['totalNeptu'],
            'hitungan' => $hitungan, 'nilai' => $nilai,
            'simpulan' => self::simpulan($hitungan, $nilai),
            'watak' => self::watak($p, $w),
            'rezeki' => self::rezeki($p, $w, $kini),
            'arahBersama' => array_values(array_intersect($p['arah'], $w['arah'])),
            'nikah' => self::nikah($p, $w, $kini),
        ];
    }

    /** Hasil hitungan yang bisa dipakai tanpa nama, urut menurut nomor kitab. */
    private static function hitungan(array $p, array $w): array
    {
        [$np, $nw] = [$p['neptu']['totalNeptu'], $w['neptu']['totalNeptu']];
        $jumlah = $np + $nw;
        $sisa = static fn(int $n, int $bagi): int => ($n - 1) % $bagi + 1;
        $hasil = [];

        $sembilan = [$sisa($np, 9), $sisa($nw, 9)];
        [$judul, $nilai, $petikan, $makna, $saran] = BacaanJodohData::ARTI_SEMBILAN[BacaanJodohData::SEMBILAN[min($sembilan) . '-' . max($sembilan)]];
        $hasil[] = ['no' => 15, 'cara' => BacaanJodohData::TOPIK[15][0], 'nama' => $judul, 'arti' => "Sisa pria $sembilan[0], sisa wanita $sembilan[1]", 'nilai' => $nilai, 'petikan' => $petikan, 'makna' => $makna, 'saran' => $saran,
            'hitung' => "Neptu pria $np dan neptu wanita $nw masing-masing dibagi sembilan. Kedua sisanya, $sembilan[0] dan $sembilan[1], dicari bersama dalam tabel."];

        [$nama, $arti, $nilai, $petikan, $makna, $saran] = BacaanJodohData::EMPAT[$sisa($jumlah, 4)];
        $hasil[] = ['no' => 16, 'cara' => BacaanJodohData::TOPIK[16][0], 'nama' => $nama, 'arti' => ucfirst($arti), 'nilai' => $nilai, 'petikan' => $petikan, 'makna' => $makna, 'saran' => $saran, 'hitung' => self::caraBagi($jumlah, 4) . ' Urutannya: sisa 1 Gonto, 2 Gembili, 3 Sri, dan habis dibagi Punggel.'];

        $urut = [$p['hari'], $w['hari']];
        usort($urut, static fn(string $a, string $b): int => array_search($a, self::HARI, true) <=> array_search($b, self::HARI, true));
        [$petikan, $nilai, $makna] = BacaanJodohData::HARI[implode('-', $urut)];
        $hasil[] = ['no' => 17, 'cara' => BacaanJodohData::TOPIK[17][0], 'nama' => $p['neptu']['hari'] . ' dan ' . $w['neptu']['hari'], 'arti' => $p['dalam']['lambangHari'][0] . ' bertemu ' . lcfirst($w['dalam']['lambangHari'][0]), 'nilai' => $nilai, 'petikan' => $petikan, 'makna' => $makna, 'saran' => null, 'hitung' => "Hari lahir kalian, {$p['neptu']['hari']} dan {$w['neptu']['hari']}, langsung dicari dalam tabel tanpa dibagi."];

        try { $tujuh = Marriage22::calculate($jumlah); } catch (LogicException) { $tujuh = null; }
        if ($tujuh !== null) {
            [$arti, $nilai, $petikan, $makna, $saran, $penolak] = BacaanJodohData::TUJUH[$tujuh['nama']];
            $hasil[] = ['no' => 22, 'cara' => BacaanJodohData::TOPIK[22][0], 'nama' => $tujuh['nama'], 'arti' => $arti, 'nilai' => $nilai, 'petikan' => $petikan, 'makna' => $makna, 'saran' => $saran, 'contoh' => BacaanJodohData::SEHARI_HARI[$tujuh['nama']], 'penolak' => $penolak, 'hitung' => $jumlah % 10 > 7 ? self::caraBagi($jumlah, 10) . ' Kitab hanya mengenal tujuh hasil, jadi pembaginya diganti 7 dan ' . ($jumlah % 7 === 0 ? 'hasilnya habis dibagi, yang berarti urutan ketujuh.' : 'sisanya menjadi ' . $jumlah % 7 . '.') : self::caraBagi($jumlah, 10)];
        }

        $lima = Marriage23::calculate($jumlah)['nama'];
        [$arti, $nilai, $makna, $saran] = BacaanJodohData::LIMA[$lima];
        $hasil[] = ['no' => 23, 'cara' => BacaanJodohData::TOPIK[23][0], 'nama' => $lima, 'arti' => $arti, 'nilai' => $nilai, 'petikan' => 'Yang baik jatuh pada Sri, Dana, dan Lungguh, sebaliknya pada: Lara, Pati.', 'contoh' => BacaanJodohData::SEHARI_HARI[$lima], 'makna' => $makna, 'saran' => $saran, 'hitung' => self::caraBagi($jumlah, 5) . ' Urutannya: sisa 1 Sri, 2 Dana, 3 Lara, 4 Pati, dan habis dibagi Lungguh.'];

        // No. 24 dan 25 memerlukan tanggal, bulan, dan tahun Jawa; hanya tersedia untuk kelahiran sejak 24 Maret 1936.
        if ($p['dalam']['jawa'] !== null && $w['dalam']['jawa'] !== null) {
            $besar = $jumlah + self::neptuTanggal($p['dalam']['jawa']) + self::neptuTanggal($w['dalam']['jawa']);
            $asal = "Neptu hari, pasaran, tanggal, bulan, dan tahun Jawa kalian berjumlah $besar.";
            [$nama, $nilai, $petikan, $makna] = BacaanJodohData::TIGA_WALI[$besar % 3];
            $hasil[] = ['no' => 24, 'cara' => BacaanJodohData::TOPIK[24][0], 'nama' => $nama, 'arti' => 'Satu dari tiga orang di meja akad', 'nilai' => $nilai, 'petikan' => $petikan, 'makna' => $makna, 'saran' => null, 'hitung' => "$asal Dibagi sembilan, " . ($besar % 9 === 0 ? 'tidak bersisa.' : 'sisanya ' . $besar % 9 . '.') . ' Sisa 1, 4, atau 7 berarti Wali. Sisa 2, 5, atau 8 berarti Penghulu. Sisa 3, 6, atau habis dibagi berarti Pengantin.'];
            [$nama, $nilai, $petikan, $makna] = BacaanJodohData::TIGA_BEGJA[$besar % 3];
            $hasil[] = ['no' => 25, 'cara' => BacaanJodohData::TOPIK[25][0], 'nama' => $nama, 'arti' => 'Dari jumlah yang sama', 'nilai' => $nilai, 'petikan' => $petikan, 'makna' => $makna, 'saran' => null, 'hitung' => "$asal Dibagi tiga, " . ($besar % 3 === 0 ? 'tidak bersisa.' : 'sisanya ' . $besar % 3 . '.') . ' Urutannya: sisa 1 Begja, 2 Lara, dan habis dibagi Pati.'];
        }
        return $hasil;
    }

    private static function caraBagi(int $jumlah, int $bagi): string
    {
        return "Jumlah neptu kalian $jumlah. Dibagi $bagi, " . ($jumlah % $bagi === 0 ? 'tidak bersisa' : 'sisanya ' . $jumlah % $bagi) . '.';
    }

    /** No. 24: tanggal Jawa ditambah neptu bulan dan neptu tahun. */
    public static function neptuTanggal(array $jawa): int
    {
        return $jawa['tanggal'] + BacaanJodohData::NEPTU_BULAN[array_search($jawa['bulan'], KalenderJawa::BULAN, true)] + BacaanJodohData::NEPTU_TAHUN[$jawa['namaTahun']];
    }

    private static function simpulan(array $hitungan, array $nilai): array
    {
        $banyak = count($hitungan);
        $sebut = static fn(int $n): string => BacaanDalam::gabung(array_map(static fn(array $h): string => lcfirst($h['cara']) . ($h['no'] === 17 ? '' : ' (' . $h['nama'] . ')'), array_values(array_filter($hitungan, static fn(array $h): bool => $h['nilai'] === $n))));
        $porsi = ($nilai[2] + $nilai[1] / 2) / $banyak;
        [$judul, $teks] = match (true) {
            $porsi >= .7 => ['Banyak yang merestui', 'Sebagian besar hitungan kitab menilai pertemuan kalian baik. Orang tua dulu akan lega membaca hasil seperti ini, lalu langsung membicarakan hari akadnya.'],
            $porsi >= .5 => ['Lebih banyak baiknya', 'Tanda baik lebih banyak daripada peringatannya. Kitab membaca kalian cocok berjalan bersama, dengan beberapa hal yang perlu disepakati sejak awal.'],
            $porsi >= .3 => ['Perlu saling menyesuaikan', 'Peringatannya lebih banyak daripada tanda baiknya, dan keduanya sama-sama ada. Orang Jawa tidak langsung mundur karena hasil seperti ini. Mereka mencari hari yang bersih, mengadakan selamatan, dan meminta nasihat orang tua.'],
            default => ['Perlu laku lebih', 'Kebanyakan hitungan memberi peringatan. Orang dulu membacanya sebagai pasangan yang perlu laku lebih: prihatin, sabar, dan tidak tergesa-gesa. Banyak hal dalam rumah tangga ditentukan oleh sikap berdua, dan bagian itu tidak bisa dihitung dengan neptu.'],
        };
        $rinci = '';
        if ($nilai[2] > 0) $rinci .= 'Tanda baik datang dari ' . $sebut(2) . '.';
        if ($nilai[1] > 0) $rinci .= ' Yang bernilai campuran adalah ' . $sebut(1) . '.';
        if ($nilai[0] > 0) $rinci .= ' Yang memberi peringatan adalah ' . $sebut(0) . '.';
        return ['judul' => $judul, 'teks' => $teks, 'rinci' => trim($rinci), 'banyak' => $banyak];
    }

    private static function watak(array $p, array $w): array
    {
        $kunci = static fn(array $o, string $j): array => array_column($o['dalam']['benang'][$j], 'kunci');
        $sebut = static fn(array $daftar, string $j): string => BacaanDalam::gabung(array_map(static fn(string $k): string => lcfirst(($j === 'kuat' ? BacaanDalamData::KEKUATAN : BacaanDalamData::JAGA)[$k][0]), $daftar));
        [$kp, $kw, $jp, $jw] = [$kunci($p, 'kuat'), $kunci($w, 'kuat'), $kunci($p, 'jaga'), $kunci($w, 'jaga')];
        $samaKuat = array_values(array_intersect($kp, $kw));
        $bedaP = array_values(array_diff($kp, $kw));
        $bedaW = array_values(array_diff($kw, $kp));
        $samaJaga = array_values(array_intersect($jp, $jw));

        $kuat = [];
        if ($samaKuat !== []) $kuat[] = 'Kalian punya kekuatan yang sama: ' . $sebut($samaKuat, 'kuat') . '. Kesamaan ini membuat kalian cepat saling memahami tanpa banyak penjelasan.';
        if ($bedaP !== [] && $bedaW !== []) $kuat[] = 'Kekuatan pihak pria ada pada ' . $sebut($bedaP, 'kuat') . '. Kekuatan pihak wanita ada pada ' . $sebut($bedaW, 'kuat') . '. Bagi tugas rumah menurut kekuatan ini, supaya masing-masing mengerjakan hal yang memang ia kuasai.';

        $tolong = [];
        foreach ([[$jp, $kw, 'pihak pria', 'pihak wanita'], [$jw, $kp, 'pihak wanita', 'pihak pria']] as [$jaga, $punya, $satu, $lain]) {
            foreach ($jaga as $j) {
                [$obat, $kalimat] = BacaanJodohData::PENOLONG[$j];
                if (in_array($obat, $punya, true)) $tolong[] = sprintf($kalimat, $satu, $lain);
            }
        }
        $rawan = $samaJaga === []
            ? 'Sisi yang perlu dijaga pada kalian berbeda. Pihak pria perlu menjaga ' . $sebut($jp, 'jaga') . ', sedangkan pihak wanita perlu menjaga ' . $sebut($jw, 'jaga') . '. Ketika yang satu sedang lemah, yang lain biasanya masih bisa berpikir jernih.'
            : 'Kalian punya sisi rawan yang sama: ' . $sebut($samaJaga, 'jaga') . '. Karena bisa muncul bersamaan, aturannya perlu dibuat ketika suasana sedang baik.';
        return ['kuat' => $kuat, 'tolong' => $tolong, 'rawan' => $rawan, 'sepakat' => array_map(static fn(string $k): array => BacaanJodohData::SEPAKAT[$k], array_slice(array_values(array_unique([...$samaJaga, ...$jp, ...$jw])), 0, 4))];
    }

    /** Nilai Pal Srigati berdua untuk 24 tahun, dilihat pada akhir tiap tahun lalu dikelompokkan. */
    private static function rezeki(array $p, array $w, DateTimeImmutable $kini): ?array
    {
        $awal = (int) $kini->format('Y');
        $baris = [];
        for ($y = $awal; $y < $awal + 24; $y++) {
            $akhir = new DateTimeImmutable("$y-12-31", $kini->getTimezone());
            // Tabel Pal Srigati berhenti pada usia 108 tahun.
            if (min($p['lahir'], $w['lahir'])->modify('+108 years') < $akhir) break;
            $n = array_map(static fn(array $o): int => PalSrigati::getValue($o['neptu']['totalNeptu'], PalSrigati::getPeriodKeyForDateOfBirth($o['lahir'], $akhir)), [$p, $w]);
            $k = count($baris) - 1;
            if ($k >= 0 && [$baris[$k]['pria'], $baris[$k]['wanita']] === $n) { $baris[$k]['sampai'] = $y; continue; }
            $jenis = match (true) { min($n) >= 4 => 'lapang', max($n) >= 5 => 'topang', max($n) <= 2 => 'sempit', default => 'pelan' };
            $baris[] = ['dari' => $y, 'sampai' => $y, 'pria' => $n[0], 'wanita' => $n[1], 'jenis' => $jenis, 'nama' => BacaanJodohData::REZEKI[$jenis][0]];
        }
        if ($baris === []) return null;
        $tahun = static fn(array $b): string => $b['dari'] === $b['sampai'] ? (string) $b['dari'] : $b['dari'] . '–' . $b['sampai'];
        $baris = array_map(static fn(array $b): array => $b + ['tahun' => $tahun($b)], $baris);
        $total = array_map(static fn(array $b): int => $b['pria'] + $b['wanita'], $baris);
        return ['baris' => $baris, 'terbaik' => $baris[array_search(max($total), $total, true)], 'tersempit' => $baris[array_search(min($total), $total, true)], 'kini' => $baris[0]];
    }

    /** Tanggal akad dalam setahun, dikelompokkan per bulan Jawa, lengkap dengan jam akad No. 35. */
    private static function nikah(array $p, array $w, DateTimeImmutable $kini): array
    {
        $cukup = max($p['lahir'], $w['lahir'])->modify('+' . self::USIA_NIKAH . ' years');
        $naas = ['pria' => $p['dalam']['waktu']['naas'], 'wanita' => $w['dalam']['waktu']['naas']];
        if ($cukup > $kini) return ['bulan' => [], 'naas' => $naas, 'cukupUmur' => false];
        $semua = BacaanDalam::tanggalBaik($kini, array_column($naas, 'weton'), PHP_INT_MAX, 365)['nikah'];
        $bulan = [];
        foreach ($semua as $t) {
            $pasaran = explode(' ', $t['weton'])[1];
            $bulan[$t['bulan']][] = $t + ['slamet' => BacaanJodohData::JAM_AKAD[$pasaran][0], 'rejeki' => BacaanJodohData::JAM_AKAD[$pasaran][1], 'rahayu' => str_contains($t['catatan'], 'rahayu')];
        }
        foreach ($bulan as $nama => $isi) {
            // Hari rahayu didahulukan, paling banyak enam tanggal per bulan, lalu diurutkan lagi menurut waktu.
            usort($isi, static fn(array $a, array $b): int => [$b['rahayu'], $a['selisih']] <=> [$a['rahayu'], $b['selisih']]);
            $isi = array_slice($isi, 0, 6);
            usort($isi, static fn(array $a, array $b): int => $a['selisih'] <=> $b['selisih']);
            $bulan[$nama] = $isi;
        }
        return ['bulan' => $bulan, 'naas' => $naas, 'cukupUmur' => true];
    }
}
