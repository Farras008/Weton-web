<?php
require_once __DIR__ . '/ArticleData.php';
require_once __DIR__ . '/ArtikelHitung.php';

/** Isi beranda di bawah form; semuanya berganti mengikuti tanggal. */
final class Beranda
{
    /** Cerita pilihan; lima diambil bergantian setiap hari. */
    public const CERITA = [
        'neptu-15', 'bulan-sura', 'arti-mimpi-ular', 'watak-lahir-hari-kamis', 'malam-midodareni',
        'neptu-13', 'nyadran-ziarah-kubur', 'arti-suara-burung-gagak', 'watak-lahir-pasaran-kliwon', 'pranata-mangsa',
        'tedak-siten', 'watak-lahir-hari-senin', 'neptu-18', 'arti-kedutan-mata', 'wuku-watugunung',
        'neptu-17', 'katuranggan-perkutut', 'siraman-pengantin-jawa', 'watak-lahir-pasaran-wage', 'arti-gerhana-dan-gempa-menurut-primbon',
        'menanam-ari-ari-bayi', 'watak-lahir-hari-selasa', 'neptu-10', 'arah-rumah-menurut-weton', 'arti-mimpi-gigi-copot-dan-tubuh',
    ];

    public const PEPATAH = [
        ['Urip iku urup', 'Hidup itu menyala. Jadilah terang bagi orang lain, sekecil apa pun.'],
        ['Alon-alon waton kelakon', 'Pelan-pelan asalkan terlaksana.'],
        ['Becik ketitik, ala ketara', 'Yang baik akan terbukti, yang buruk akan terlihat.'],
        ['Aja rumangsa bisa, nanging bisaa rumangsa', 'Jangan merasa bisa, tetapi bisalah merasa.'],
        ['Sapa nandur bakal ngundhuh', 'Siapa menanam akan memanen.'],
        ['Witing tresna jalaran saka kulina', 'Cinta tumbuh karena terbiasa.'],
        ['Ngelmu iku kalakone kanthi laku', 'Ilmu terwujud lewat perbuatan.'],
        ['Urip mung mampir ngombe', 'Hidup hanya singgah untuk minum.'],
        ['Crah agawe bubrah, rukun agawe santosa', 'Pertengkaran merusak, kerukunan menguatkan.'],
        ['Wani ngalah, luhur wekasane', 'Berani mengalah, mulia pada akhirnya.'],
        ['Gusti ora sare', 'Tuhan tidak tidur.'],
    ];

    private static function urutan(DateTimeImmutable $hari): int
    {
        return (int) (new DateTimeImmutable('2026-01-01', $hari->getTimezone()))->diff($hari)->format('%r%a');
    }

    /** @return array<string, array> slug => artikel */
    public static function cerita(DateTimeImmutable $hari): array
    {
        $n = count(self::CERITA);
        $hasil = [];
        for ($i = 0; $i < 5; $i++) {
            $slug = self::CERITA[(((self::urutan($hari) * 5 + $i) % $n) + $n) % $n];
            $hasil[$slug] = ArticleData::find($slug);
        }
        return $hasil;
    }

    /** @return array{0: string, 1: string} */
    public static function pepatah(DateTimeImmutable $hari): array
    {
        $n = count(self::PEPATAH);
        return self::PEPATAH[((self::urutan($hari) % $n) + $n) % $n];
    }

    /** @return array{0: DateTimeImmutable, 1: array} tanggal 1 bulan Jawa berikutnya */
    public static function bulanBerikutnya(DateTimeImmutable $hari): array
    {
        do $hari = $hari->modify('+1 day'); while (KalenderJawa::get($hari)['tanggal'] !== 1);
        return [$hari, KalenderJawa::get($hari)];
    }

    public static function mangsa(DateTimeImmutable $hari): string
    {
        return preg_replace('~^Saat ini berjalan mangsa (\w+)\..*$~s', '$1', ArtikelHitung::blok('mangsa-kini', '', $hari)[0]);
    }

    /** Alamat kalender bulan ini, atau null kalau bulannya belum ditulis. */
    public static function kalender(DateTimeImmutable $hari): ?string
    {
        $slug = 'kalender-jawa-' . strtolower(BirthArticle::BULAN[(int) $hari->format('n')]) . '-' . $hari->format('Y');
        return ArticleData::find($slug) ? $slug : null;
    }
}
