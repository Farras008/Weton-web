<?php
require_once __DIR__ . '/../lib/MarriageCalculator.php';

for ($total = 14; $total <= 36; $total++) {
    if (!isset(Marriage22::calculate($total)['nama'])) throw new RuntimeException("No. 22 tidak lengkap untuk total $total");
    $result23 = Marriage23::calculate($total);
    if (!isset($result23['nama'], $result23['status'], $result23['makna'])) throw new RuntimeException("No. 23 tidak lengkap untuk total $total");
}
$ahadWage = MarriageCalculator::getMarriageResult(9, 8);
if ($ahadWage['combinedNeptu'] !== 17 || $ahadWage['result23']['nama'] !== 'Dana' || $ahadWage['result23']['status'] !== 'baik') throw new RuntimeException('Ahad Wage + Selasa Legi harus menghasilkan Dana (baik).');
foreach (MarriageCalculator::getPartnerRecommendations(9) as $group) foreach ($group as $row) if (!isset($row['result23'])) throw new RuntimeException('Rekomendasi jodoh tidak lengkap.');
echo "Marriage calculator tests passed\n";
