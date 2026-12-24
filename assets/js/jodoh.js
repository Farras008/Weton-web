/** Weton dan jumlah neptu langsung terlihat selagi formulir cek jodoh diisi. Hitungan resminya tetap di server. */
(() => {
    const form = document.querySelector('.jd-form');
    if (!form) return;
    const HARI = [['Minggu', 5], ['Senin', 4], ['Selasa', 3], ['Rabu', 7], ['Kamis', 8], ['Jumat', 6], ['Sabtu', 9]];
    const PASARAN = [['Legi', 5], ['Pahing', 9], ['Pon', 7], ['Wage', 4], ['Kliwon', 8]];
    const cincin = form.querySelector('[data-jumlah]');
    const angka = cincin.querySelector('strong');

    const weton = (peran) => {
        const isi = (nama) => form.elements[`${peran}_${nama}`].value.trim();
        const [t, b, y] = [isi('tanggal'), isi('bulan'), isi('tahun')];
        if (!/^\d{1,2}$/.test(t) || !b || !/^\d{4}$/.test(y) || +y < 1900 || !isi('waktu')) return null;
        const lahir = new Date(Date.UTC(+y, b - 1, +t));
        if (lahir.getUTCDate() !== +t || lahir > new Date()) return null;
        // 17 Mei 1998 adalah Minggu Pahing. Kelahiran malam masuk hari berikutnya.
        const selisih = (lahir - Date.UTC(1998, 4, 17)) / 864e5 + (isi('waktu') === 'malam' ? 1 : 0);
        const [hari, nh] = HARI[((selisih % 7) + 7) % 7];
        const [pasaran, np] = PASARAN[(((selisih + 1) % 5) + 5) % 5];
        return { nama: `${hari} ${pasaran}`, neptu: nh + np };
    };

    const segarkan = () => {
        const dua = ['pria', 'wanita'].map((peran) => {
            const w = weton(peran);
            const kotak = form.querySelector(`[data-orang="${peran}"]`);
            const keluar = kotak.querySelector('output');
            const teks = w ? `${w.nama}, neptu ${w.neptu}` : keluar.dataset.kosong;
            if (keluar.textContent !== teks) keluar.textContent = teks;
            kotak.classList.toggle('terisi', !!w);
            return w;
        });
        const lengkap = dua.every(Boolean);
        angka.textContent = lengkap ? dua[0].neptu + dua[1].neptu : '?';
        cincin.classList.toggle('menyala', lengkap);
    };
    form.addEventListener('input', segarkan);
    form.addEventListener('change', segarkan);
    window.addEventListener('pageshow', segarkan);
    segarkan();
})();
