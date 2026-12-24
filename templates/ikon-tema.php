<?php
/** Ikon garis untuk tema artikel ($ikonTema). */
$garis = [
    'hari' => '<circle cx="24" cy="24" r="8"/><path d="M24 6v5M24 37v5M6 24h5M37 24h5M11 11l4 4M33 33l4 4M37 11l-4 4M15 33l-4 4"/>',
    'neptu' => '<rect x="7" y="8" width="34" height="32" rx="4"/><path d="M7 16h34M7 24h34M7 32h34"/><circle cx="15" cy="16" r="3"/><circle cx="23" cy="16" r="3"/><circle cx="33" cy="24" r="3"/><circle cx="25" cy="24" r="3"/><circle cx="15" cy="32" r="3"/><circle cx="33" cy="32" r="3"/>',
    'penanggalan' => '<rect x="8" y="11" width="32" height="29" rx="4"/><path d="M8 20h32M16 7v8M32 7v8"/><path d="M28 35a7 7 0 1 1-3-11 6 6 0 0 0 3 11Z"/>',
    'wuku' => '<circle cx="24" cy="24" r="17"/><circle cx="24" cy="24" r="7"/><path d="M24 7v10M24 31v10M7 24h10M31 24h10M12 12l7 7M29 29l7 7M36 12l-7 7M19 29l-7 7"/>',
    'bulan' => '<path d="M33 31A16 16 0 1 1 25 8a13 13 0 0 0 8 23Z"/><path d="M36 10v6M33 13h6M40 22v4M38 24h4"/>',
    'mimpi' => '<path d="M14 34h21a8 8 0 0 0 1-16 12 12 0 0 0-23-1 9 9 0 0 0 1 17Z"/><path d="M20 23h7l-7 6h7"/>',
    'tubuh' => '<path d="M5 24s7-12 19-12 19 12 19 12-7 12-19 12S5 24 5 24Z"/><circle cx="24" cy="24" r="6"/>',
    'hewan' => '<path d="M8 29c0-9 7-15 15-15 3-5 9-5 11 0l6 3-6 3c0 10-7 15-15 15H8l5-5"/><path d="M18 24c4 0 8-2 10-5M20 35v6M26 34v7"/><circle cx="30" cy="16" r="1"/>',
    'alam' => '<path d="M13 28h22a7 7 0 0 0 1-14 11 11 0 0 0-21-1 8 8 0 0 0-2 15Z"/><path d="M25 26l-5 8h7l-4 8M14 34l-2 5M36 34l-2 5"/>',
    'pengantin' => '<circle cx="18" cy="28" r="11"/><circle cx="30" cy="28" r="11"/><path d="M20 11l4-5 4 5-4 5Z"/>',
    'anak' => '<path d="M9 22h30a15 15 0 0 1-30 0Z"/><path d="M24 22V7a15 15 0 0 1 15 15M10 41c8 3 20 3 28 0M16 35l-2 6M32 35l2 6"/>',
    'kalender' => '<rect x="8" y="11" width="32" height="29" rx="4"/><path d="M8 20h32M16 7v8M32 7v8M16 27h3M23 27h3M30 27h3M16 33h3M23 33h3"/>',
    'rumah' => '<path d="M5 25l12-7 3-8h8l3 8 12 7M11 23v17h26V23M20 40V29h8v11M17 18h14"/>',
    'leluhur' => '<path d="M24 40V22M24 28c-9 0-13-5-13-12 8 0 13 4 13 12ZM24 24c0-9 5-14 13-15 0 9-4 15-13 15ZM12 40h24"/>',
][$ikonTema];
?><svg class="topic-icon" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $garis ?></svg>
