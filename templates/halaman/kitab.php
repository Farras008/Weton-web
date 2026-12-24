<?php /** Gambar kitab untuk halaman Tentang. Ilustrasi kami sendiri, bukan tiruan sampul cetakannya. */ ?>
<svg class="hl-kitab" viewBox="0 0 360 430" role="img" aria-label="Ilustrasi kitab tua bertuliskan Betaljemur Adammakna">
    <defs>
        <linearGradient id="kulit" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#8a3040"/><stop offset="1" stop-color="#42131c"/></linearGradient>
        <linearGradient id="emas" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#fbe9bb"/><stop offset="1" stop-color="#d3a349"/></linearGradient>
    </defs>
    <ellipse cx="186" cy="410" rx="150" ry="13" fill="#041a15" opacity=".55"/>
    <g transform="rotate(-4 180 215)">
        <path fill="#cdb176" d="M58 34h262v362H58Z"/>
        <path stroke="#a2844a" stroke-width="1.3" d="M312 40v352M316 40v352M308 40v352M62 388h250M62 392h250"/>
        <path fill="url(#kulit)" stroke="#2f0c13" stroke-width="2" d="M44 22h254q8 0 8 8v348q0 8-8 8H44q-8 0-8-8V30q0-8 8-8Z"/>
        <path fill="#2f0c13" opacity=".5" d="M36 30q0-8 8-8h16v364H44q-8 0-8-8Z"/>
        <g fill="none" stroke="url(#emas)"><rect x="76" y="40" width="212" height="328" rx="5" stroke-width="3"/><rect x="84" y="48" width="196" height="312" rx="3" stroke-width="1.2"/></g>
        <g fill="url(#emas)"><?php foreach ([[96, 60], [268, 60], [96, 348], [268, 348]] as [$x, $y]): ?><path d="M<?= $x ?> <?= $y - 8 ?>q2 6 8 8-6 2-8 8-2-6-8-8 6-2 8-8Z"/><?php endforeach; ?></g>
        <g fill="none" stroke="url(#emas)" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round">
            <path d="M182 72c8 26 44 50 52 88 5 24-8 40-26 46h-52c-18-6-31-22-26-46 8-38 44-62 52-88Z"/>
            <path d="M182 100v88M182 126c-10-2-18-8-20-18 11 0 18 7 20 18ZM182 126c10-2 18-8 20-18-11 0-18 7-20 18ZM182 152c-15-1-26-8-30-21 15 0 26 7 30 21ZM182 152c15-1 26-8 30-21-15 0-26 7-30 21Z"/>
            <path d="M160 206v-14l22-15 22 15v14M172 206v-10h20v10M150 178c-6-2-9-7-9-13M214 178c6-2 9-7 9-13"/>
            <path d="M130 216h104M142 224h80"/>
        </g>
        <g fill="url(#emas)" font-family="'Playfair Display', Georgia, serif" font-weight="700" text-anchor="middle"><text x="182" y="262" font-size="17">Kitab Primbon</text><text x="182" y="296" font-size="32" letter-spacing="-.6">Betaljemur</text><text x="182" y="329" font-size="32" letter-spacing="-.6">Adammakna</text></g>
        <path fill="#d9af56" d="M250 380h18v42l-9-9-9 9Z"/>
    </g>
</svg>
