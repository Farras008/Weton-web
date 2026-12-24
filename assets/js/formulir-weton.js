/** Weton dan neptu langsung terlihat selagi formulir cek weton atau cek jodoh diisi. Hitungan resminya tetap di server. */
(() => {
    const form = document.querySelector('.jd-form');
    if (!form) return;
    const HARI = [['Minggu', 5], ['Senin', 4], ['Selasa', 3], ['Rabu', 7], ['Kamis', 8], ['Jumat', 6], ['Sabtu', 9]];
    const PASARAN = [['Legi', 5], ['Pahing', 9], ['Pon', 7], ['Wage', 4], ['Kliwon', 8]];
    const cincin = document.querySelector('[data-jumlah]');
    const angka = cincin.querySelector('strong');
    const judul = cincin.querySelector('span');
    const roda = document.querySelectorAll('[data-roda]');

    const weton = (awalan) => {
        const isi = (nama) => form.elements[awalan + nama].value.trim();
        const [t, b, y] = [isi('tanggal'), isi('bulan'), isi('tahun')];
        if (!/^\d{1,2}$/.test(t) || !b || !/^\d{4}$/.test(y) || +y < 1900 || !isi('waktu')) return null;
        const lahir = new Date(Date.UTC(+y, b - 1, +t));
        if (lahir.getUTCDate() !== +t || lahir > new Date()) return null;
        // 17 Mei 1998 adalah Minggu Pahing. Kelahiran malam masuk hari berikutnya.
        const selisih = (lahir - Date.UTC(1998, 4, 17)) / 864e5 + (isi('waktu') === 'malam' ? 1 : 0);
        const [h, p] = [((selisih % 7) + 7) % 7, (((selisih + 1) % 5) + 5) % 5];
        return { h, p, nama: `${HARI[h][0]} ${PASARAN[p][0]}`, neptu: HARI[h][1] + PASARAN[p][1] };
    };
    const tulis = (keluar, teks) => { if (keluar.textContent !== teks) keluar.textContent = teks; };
    const nyala = (jumlah) => {
        angka.textContent = jumlah ?? cincin.dataset.kosong;
        judul.textContent = jumlah === null ? judul.dataset.kosong : 'Neptu';
        cincin.classList.toggle('menyala', jumlah !== null);
    };

    const berdua = () => {
        const dua = ['pria', 'wanita'].map((peran) => {
            const w = weton(`${peran}_`);
            const kotak = form.querySelector(`[data-orang="${peran}"]`);
            const keluar = kotak.querySelector('output');
            tulis(keluar, w ? `${w.nama}, neptu ${w.neptu}` : keluar.dataset.kosong);
            kotak.classList.toggle('terisi', !!w);
            return w;
        });
        nyala(dua.every(Boolean) ? dua[0].neptu + dua[1].neptu : null);
    };

    /** Putar satu cincin lewat jalan terpendek sampai bagian ke-n berada di puncak. */
    const putar = (cincinRoda, n) => {
        const juring = [...cincinRoda.children];
        const kini = +cincinRoda.dataset.sudut;
        const beda = ((-n * 360 / juring.length - kini) % 360 + 540) % 360 - 180;
        cincinRoda.dataset.sudut = kini + beda;
        cincinRoda.style.transform = `rotate(${kini + beda}deg)`;
        juring.forEach((j, i) => j.classList.toggle('puncak', i === n));
    };
    const sendiri = () => {
        const w = weton('');
        const keluar = document.querySelector('[data-weton]');
        tulis(keluar, w ? w.nama : keluar.dataset.kosong);
        keluar.classList.toggle('terisi', !!w);
        nyala(w ? w.neptu : null);
        document.querySelector('.cw-panggung')?.setAttribute('data-waktu', form.elements.waktu.value);
        roda.forEach((c) => putar(c, w ? w[c.dataset.roda] : +c.dataset.kini));
    };

    const segarkan = form.querySelector('[data-orang]') ? berdua : sendiri;
    // Saat halaman dibuka, roda berputar sebentar menuju weton hari ini.
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) roda.forEach((c, i) => {
        c.dataset.sudut = +c.dataset.sudut + (i ? 130 : -130);
        c.style.transition = 'none';
        c.style.transform = `rotate(${c.dataset.sudut}deg)`;
        c.getBoundingClientRect();
        c.style.transition = '';
    });
    form.addEventListener('input', (e) => {
        if (e.target.inputMode === 'numeric') e.target.value = e.target.value.replace(/\D/g, '');
        segarkan();
    });
    form.addEventListener('change', segarkan);
    window.addEventListener('pageshow', segarkan);
    segarkan();
})();
