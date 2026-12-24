<?php
/** Gambar panggung cek weton: $gambar('simbah'|'joglo'|'surya'|'rembulan'|'bukit'). */
$gambar = static function (string $apa): void {
    switch ($apa): case 'simbah': ?>
<svg class="cw-simbah" viewBox="0 0 240 238" aria-hidden="true">
    <path fill="#5c3415" stroke="#d9af56" stroke-width="2" d="M10 238c-2-32 26-50 62-50h96c36 0 64 18 62 50Z"/>
    <g fill="none" stroke="#e3bd68" stroke-opacity=".6" stroke-width="1.5"><?php foreach ([[36, 222], [62, 210], [62, 230], [88, 224], [152, 224], [178, 210], [178, 230], [204, 222]] as [$x, $y]): ?><path d="M<?= $x ?> <?= $y ?>m-9 0q9-9 18 0q-9 9-18 0"/><?php endforeach; ?></g>
    <path fill="#c9ad79" stroke="#d9af56" stroke-width="2" stroke-linejoin="round" d="M46 206c-8-46 6-80 50-90l24-6 24 6c44 10 58 44 50 90l-34 4H80Z"/>
    <path fill="none" stroke="#6a4a1c" stroke-opacity=".75" stroke-width="3" d="M62 142v62M76 130v76M90 122v84M150 122v84M164 130v76M178 142v62"/>
    <path fill="none" stroke="#17493b" stroke-opacity=".8" stroke-width="1.5" d="M69 136v68M83 126v80M157 126v80M171 136v68"/>
    <path fill="#b9805a" d="M106 98h28v18l-14 16-14-16Z"/>
    <path fill="none" stroke="#6a4a1c" stroke-width="3" stroke-linejoin="round" d="m104 112 16 21 16-21M120 133v50"/>
    <ellipse cx="89" cy="76" rx="6" ry="9" fill="#a87049"/><ellipse cx="151" cy="76" rx="6" ry="9" fill="#a87049"/>
    <path fill="#f4eee0" d="M88 58h64c4 12 3 22 0 30h-6V64H94v24h-6c-3-8-4-18 0-30Z"/>
    <path fill="#c08a62" d="M92 60c0-17 11-24 28-24s28 7 28 24v16c0 20-13 36-28 36S92 96 92 76Z"/>
    <path fill="#f4eee0" d="M108 104c4 3 8 4 12 4s8-1 12-4c1 9-4 19-12 23-8-4-13-14-12-23Z"/>
    <path fill="none" stroke="#c9bfa8" stroke-width="1.3" stroke-linecap="round" d="M114 110c0 5 2 9 4 12M126 110c0 5-2 9-4 12"/>
    <path fill="none" stroke="#8a3f30" stroke-width="2.4" stroke-linecap="round" d="M113 97c4 3 10 3 14 0"/>
    <path fill="#fffaf0" d="M120 88c-7-3-15-1-20 6 8 1 15 0 20-3 5 3 12 4 20 3-5-7-13-9-20-6Z"/>
    <path fill="#5c3415" stroke="#d9af56" stroke-width="1.8" stroke-linejoin="round" d="M87 60c-4-26 9-38 33-38s37 12 33 38c-10-8-21-10-33-4-12-6-23-4-33 4Z"/>
    <path fill="none" stroke="#e3bd68" stroke-width="1.3" stroke-linecap="round" d="M88 52c10-7 22-6 32 4 10-10 22-11 32-4M90 42c12-4 23 0 30 14 7-14 18-18 30-14M99 29c11 3 18 12 21 27 3-15 10-24 21-27"/><path fill="none" stroke="#e3bd68" stroke-width="1.2" d="M97 36m-3 0q3-3 6 0q-3 3-6 0M143 36m-3 0q3-3 6 0q-3 3-6 0M120 30m-4 0q4-4 8 0q-4 4-8 0"/>
    <path fill="none" stroke="#f4eee0" stroke-width="3" stroke-linecap="round" d="M99 65c4-3 9-3 13 0M128 65c4-3 9-3 13 0"/>
    <path fill="none" stroke="#4d2d18" stroke-width="1.9" stroke-linecap="round" d="M101 76c3 3 7 3 10 0M129 76c3 3 7 3 10 0"/>
    <path fill="none" stroke="#7d5330" stroke-width="1.6" stroke-linecap="round" d="M119 76c-1 5-3 7-1 9h4"/>
    <g fill="#fffaf0" fill-opacity=".18" stroke="#f0cf83" stroke-width="1.8"><circle cx="106" cy="76" r="9.5"/><circle cx="134" cy="76" r="9.5"/><path fill="none" d="M115.5 75c3-2 6-2 9 0"/></g>
    <path fill="#6f2430" stroke="#d9af56" stroke-width="2" stroke-linejoin="round" d="M120 218c-18-9-38-10-58-5v-45c20-5 40-4 58 5 18-9 38-10 58-5v45c-20-5-40-4-58 5Z"/>
    <path fill="#fffaf0" d="M118 211c-15-7-32-8-50-4v-38c18-4 35-3 50 5ZM122 211c15-7 32-8 50-4v-38c-18-4-35-3-50 5Z"/>
    <path fill="none" stroke="#a67c2e" stroke-width="1.7" stroke-linecap="round" d="M76 177c12-2 23-1 33 3M76 185c12-2 23-1 33 3M76 193c12-2 23-1 33 3M164 193c-12-2-23-1-33 3"/>
    <g fill="none" stroke="#a67c2e" stroke-width="1.7"><circle cx="148" cy="181" r="8"/><path d="M148 173v16M140 181h16"/></g>
    <g fill="#c08a62" stroke="#8a5a38" stroke-width="1.2"><path d="M48 190c2-8 12-10 20-7 4 2 4 6 0 7 4 1 4 6 0 7 3 1 3 6-1 7-10 3-22-2-19-14Z"/><path d="M192 190c-2-8-12-10-20-7-4 2-4 6 0 7-4 1-4 6 0 7-3 1-3 6 1 7 10 3 22-2 19-14Z"/></g>
</svg>
<?php break; case 'joglo': ?>
<svg class="cw-joglo" viewBox="0 0 288 200" aria-hidden="true">
    <defs><radialGradient id="cahaya-joglo" cy=".9"><stop offset="0" stop-color="#ffe6a6"/><stop offset="1" stop-color="#d9af56" stop-opacity=".25"/></radialGradient></defs>
    <g fill="none" stroke="#3a7a60" stroke-width="5" stroke-linecap="round"><path stroke="#6a4a1c" d="M252 186c-4-46 0-82 8-116"/><path d="M260 70c-12-12-26-10-34 2M260 70c-6-16-18-20-30-16M260 70c0-16 6-24 16-28M260 70c10-8 16-4 19 6"/></g>
    <path fill="url(#cahaya-joglo)" d="M34 112h188v62H34Z"/>
    <g fill="#5c3415" stroke="#d9af56" stroke-width="1.4"><path d="M30 110h9v64h-9ZM84 110h9v64h-9ZM163 110h9v64h-9ZM217 110h9v64h-9Z"/><path d="M107 124h42v50h-42Z"/></g>
    <path fill="none" stroke="#d9af56" stroke-width="1.4" d="M128 124v50M113 131h9v36h-9ZM134 131h9v36h-9Z"/>
    <g fill="#7a3d22" stroke="#d9af56" stroke-width="2" stroke-linejoin="round"><path d="M4 114 78 74h100l74 40Z"/><path d="m78 74 26-44h48l26 44Z"/></g>
    <path fill="none" stroke="#d9af56" stroke-opacity=".5" stroke-width="1.3" d="m94 74-42 40M112 74l-20 40M128 74v40M144 74l20 40M162 74l42 40M112 30l-14 44M128 30v44M144 30l14 44"/>
    <path fill="#f0cf83" d="M98 32c0-10 6-14 12-16-2 6 0 9 4 11h28c4-2 6-5 4-11 6 2 12 6 12 16Z"/>
    <path fill="#c9ad79" stroke="#d9af56" stroke-width="1.4" d="M20 174h216v10H20Z"/><path fill="#9d8250" d="M10 184h236v16H10Z"/><path fill="#c9ad79" d="M98 184h60v8H98ZM90 192h76v8H90Z"/>
</svg>
<?php break; case 'surya': ?>
<svg class="cw-surya" viewBox="0 0 90 90" aria-hidden="true"><circle cx="45" cy="45" r="19" fill="#f0cf83"/><g stroke="#f0cf83" stroke-width="3" stroke-linecap="round"><?php for ($i = 0; $i < 12; $i++): ?><path d="M45 <?= $i % 2 ? 17 : 19 ?>V<?= $i % 2 ? 11 : 6 ?>" transform="rotate(<?= $i * 30 ?> 45 45)"/><?php endfor; ?></g></svg>
<?php break; case 'rembulan': ?>
<svg class="cw-rembulan" viewBox="0 0 90 90" aria-hidden="true"><path fill="#f7ecd0" d="M50 20a27 27 0 1 0 22 38 22 22 0 0 1-22-38Z"/><g fill="#f0cf83"><path d="m68 14 2.5 6.5L77 23l-6.5 2.5L68 32l-2.5-6.5L59 23l6.5-2.5Z"/><path d="m80 38 1.700 4.300L86 44l-4.300 1.700L80 50l-1.700-4.300L74 44l4.300-1.700Z"/><circle cx="16" cy="16" r="2"/><circle cx="33" cy="8" r="1.6"/><circle cx="8" cy="40" r="1.6"/></g></svg>
<?php break; case 'bukit': ?>
<svg class="cw-bukit" viewBox="0 0 1160 190" preserveAspectRatio="none" aria-hidden="true"><path fill="#1b5a47" opacity=".55" d="M0 190C110 150 190 60 262 22q14-7 28 0c80 46 150 110 290 130 130-20 210-74 282-110q14-6 28 0c90 44 170 120 270 148Z"/><path fill="#164a3a" d="M0 190c120-46 260-60 400-36 120 20 240 20 360 0 140-24 280-10 400 36Z"/></svg>
<?php endswitch;
};
