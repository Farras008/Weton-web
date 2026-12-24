<?php
/**
 * Roda weton: cincin luar tujuh hari, cincin dalam lima pasaran. Yang berada di puncak adalah weton yang ditunjuk.
 * $roda($hari, $pasaran) menggambar roda pada weton itu; assets/js/formulir-weton.js memutarnya saat formulir diisi.
 */
$roda = static function (string $hari, string $pasaran): void {
    $cincin = [
        'h' => [212, 152, ['Minggu' => 5, 'Senin' => 4, 'Selasa' => 3, 'Rabu' => 7, 'Kamis' => 8, 'Jumat' => 6, 'Sabtu' => 9], $hari, 52],
        'p' => [148, 90, ['Legi' => 5, 'Pahing' => 9, 'Pon' => 7, 'Wage' => 4, 'Kliwon' => 8], $pasaran, 116],
    ];
    echo '<svg class="roda" viewBox="0 0 460 460" aria-hidden="true"><circle class="roda-dasar" cx="230" cy="230" r="226"/><g class="roda-titik">';
    for ($i = 0; $i < 35; $i++) echo '<circle cx="', round(230 + 219 * sin($i * 2 * M_PI / 35), 1), '" cy="', round(230 - 219 * cos($i * 2 * M_PI / 35), 1), '" r="2.2"/>';
    echo '</g>';
    foreach ($cincin as $kunci => [$luar, $dalam, $daftar, $pilih, $y]) {
        $sudut = 360 / count($daftar);
        $kini = (int) array_search($pilih, array_keys($daftar), true);
        $a = deg2rad($sudut / 2 - .7);
        $jalur = sprintf('M%.1f %.1fA%d %d 0 0 1 %.1f %.1fL%.1f %.1fA%d %d 0 0 0 %.1f %.1fZ', 230 - $luar * sin($a), 230 - $luar * cos($a), $luar, $luar, 230 + $luar * sin($a), 230 - $luar * cos($a), 230 + $dalam * sin($a), 230 - $dalam * cos($a), $dalam, $dalam, 230 - $dalam * sin($a), 230 - $dalam * cos($a));
        printf('<g class="roda-cincin" data-roda="%s" data-kini="%d" data-sudut="%.4F" style="transform:rotate(%.4Fdeg)">', $kunci, $kini, -$kini * $sudut, -$kini * $sudut);
        $i = 0;
        foreach ($daftar as $nama => $nilai) {
            printf('<g transform="rotate(%.4F 230 230)"%s><path d="%s"/><text x="230" y="%d">%s</text><text class="roda-nilai" x="230" y="%d">%d</text></g>', $i * $sudut, $i === $kini ? ' class="puncak"' : '', $jalur, $y, $nama, $y + 19, $nilai);
            $i++;
        }
        echo '</g>';
    }
    echo '<path class="roda-jarum" d="M230 27 219 4h22Z"/></svg>';
};
