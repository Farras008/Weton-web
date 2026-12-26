<?php
/** Bab watak: hari, pasaran, perpaduan keduanya, neptu, dan tanggal Jawa. */
$isiWatak = static fn(array $w): array => [['petikan', 'Petikan Primbon', ucfirst($w['sumber'])], ['Makna', $w['makna']]];
?>
<section class="bd-bab" id="watak" aria-labelledby="watak-title">
    <p class="eyebrow">Primbon Jawa No. 100, 101, 105, 109, dan 110</p>
    <h3 id="watak-title">Watak wetonmu</h3>
    <p class="bd-awal">Kitab membaca watak dari lima pintu: hari, pasaran, pertemuan keduanya, jumlah neptu, dan tanggal Jawa. Bacaannya kadang saling menguatkan dan kadang berbeda, seperti sifat orang yang berubah menurut keadaan.</p>
    <?php
    $kartu($gambarHariLahir[$neptu['hari']], 'Watak hari', $watakHari['nama'], 'No. 109', $isiWatak($watakHari));
    $kartu('wuku', 'Watak pasaran', $watakPasaran['nama'], 'No. 110', $isiWatak($watakPasaran));
    $kartu('hati', 'Watak kelahiran', $neptu['weton'], 'No. 100', $isiWatak($watakKelahiran));
    if ($watakBayi !== null) $kartu('tunas', 'Watak bayi menurut neptu', 'Neptu ' . $neptu['totalNeptu'], 'No. 105', $isiWatak($watakBayi));
    if ($watakBayiTanggal !== null) $kartu('kalender', 'Watak bayi menurut tanggal Jawa', 'Tanggal ' . $dalam['jawa']['tanggal'], $dalam['jawa']['bulan'] . ' ' . $dalam['jawa']['tahun'] . ', No. 101', $isiWatak($watakBayiTanggal));
    else echo '<p class="bd-awal">Watak menurut tanggal Jawa tidak kami tampilkan, karena sebelum 24 Maret 1936 kalender Jawa memakai kurup yang berbeda.</p>';
    ?>
</section>
