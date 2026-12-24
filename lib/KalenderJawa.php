<?php

/**
 * Tanggal Jawa (kurup Asapon, sejak 24 Maret 1936) dan wuku untuk tanggal Masehi.
 * Hasil berlaku untuk siang hari; setelah matahari terbenam mengikuti hari berikutnya.
 */
final class KalenderJawa
{
    public const BULAN = ['Sura', 'Sapar', 'Mulud', 'Bakda Mulud', 'Jumadilawal', 'Jumadilakhir', 'Rejeb', 'Ruwah', 'Pasa', 'Sawal', 'Dulkangidah', 'Besar'];

    /** Delapan tahun dalam satu windu beserta jumlah harinya (2.835 hari). */
    private const TAHUN = [['Alip', 354], ['Ehe', 355], ['Jimawal', 354], ['Je', 354], ['Dal', 355], ['Be', 354], ['Wawu', 354], ['Jimakir', 355]];

    public const WUKU = ['Sinta', 'Landep', 'Wukir', 'Kurantil', 'Tolu', 'Gumbreg', 'Warigalit', 'Warigagung', 'Julungwangi', 'Sungsang', 'Galungan', 'Kuningan', 'Langkir', 'Mandasiya', 'Julungpujut', 'Pahang', 'Kuruwelut', 'Marakeh', 'Tambir', 'Medangkungan', 'Maktal', 'Wuye', 'Manahil', 'Prangbakat', 'Bala', 'Wugu', 'Wayang', 'Kulawu', 'Dukut', 'Watugunung'];

    /** @return array{tanggal: int, bulan: string, tahun: int, namaTahun: string, wuku: string} */
    public static function get(DateTimeImmutable $date): array
    {
        $utc = new DateTimeZone('UTC');
        $hari = new DateTimeImmutable($date->format('Y-m-d'), $utc);
        // 1 Sura 1867 Alip, Selasa Pon.
        $selisih = (int) (new DateTimeImmutable('1936-03-24', $utc))->diff($hari)->format('%r%a');
        if ($selisih < 0) throw new InvalidArgumentException('Tanggal sebelum kurup Asapon tidak didukung.');

        $tahun = 1867 + intdiv($selisih, 2835) * 8;
        $sisa = $selisih % 2835;
        $i = 0;
        while ($sisa >= self::TAHUN[$i][1]) $sisa -= self::TAHUN[$i++][1];

        $bulan = 0;
        // Bulan ganjil 30 hari dan genap 29 hari; hari tambahan tahun panjang jatuh di akhir Besar.
        while ($bulan < 11 && $sisa >= ($panjang = $bulan % 2 === 0 ? 30 : 29)) {
            $sisa -= $panjang;
            $bulan++;
        }

        return [
            'tanggal' => $sisa + 1,
            'bulan' => self::BULAN[$bulan],
            'tahun' => $tahun + $i,
            'namaTahun' => self::TAHUN[$i][0],
            'wuku' => self::wuku($hari),
        ];
    }

    /** Wuku berganti tiap Minggu; 1 Februari 1998 adalah awal wuku Sinta. Putarannya tidak bergantung pada kurup. */
    public static function wuku(DateTimeImmutable $date): string
    {
        $utc = new DateTimeZone('UTC');
        $selisih = (int) (new DateTimeImmutable('1998-02-01', $utc))->diff(new DateTimeImmutable($date->format('Y-m-d'), $utc))->format('%r%a');
        return self::WUKU[(((int) floor($selisih / 7)) % 30 + 30) % 30];
    }
}
