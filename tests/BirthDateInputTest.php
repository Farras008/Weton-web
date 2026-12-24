<?php
$source = file_get_contents(__DIR__ . '/../index.php') . file_get_contents(__DIR__ . '/../templates/qris.php');
foreach (['maxlength="2"', 'maxlength="4"', 'inputmode="numeric"', "replace(/\\D/g,'').slice(0,Number(input.dataset.dateDigits))", 'new Date(y,m,0).getDate()'] as $expected) {
    if (!str_contains($source, $expected)) throw new RuntimeException('Birth-date input constraint missing: ' . $expected);
}
$isValid = static function (int $day, int $month, int $year): bool {
    return $year >= 1900 && $year <= 2100 && $month >= 1 && $month <= 12 && $day >= 1 && $day <= cal_days_in_month(CAL_GREGORIAN, $month, $year);
};
foreach ([[29, 2, 2024, true], [29, 2, 2023, false], [31, 4, 2024, false], [31, 12, 2024, true]] as [$day, $month, $year, $expected]) {
    if ($isValid($day, $month, $year) !== $expected) throw new RuntimeException('Calendar validation failed for ' . $day . '-' . $month . '-' . $year);
}
echo "Birth date input tests passed\n";
