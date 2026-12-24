(() => {
    const panel = document.querySelector('.kal-rinci');
    const hari = [...document.querySelectorAll('.kal-hari')];
    if (!panel || !hari.length) return;

    const isi = (nama, nilai) => { panel.querySelector(`[data-isi="${nama}"]`).textContent = nilai; };
    const pilih = (tombol) => {
        const d = JSON.parse(tombol.dataset.hari);
        hari.forEach((h) => h.setAttribute('aria-pressed', String(h === tombol)));
        ['weton', 'masehi', 'hijriah', 'jawa', 'wuku', 'neptu'].forEach((k) => isi(k, d[k]));
        const link = panel.querySelector('a');
        link.href = d.link;
        link.textContent = `Watak weton ${d.weton}`;
        panel.querySelector('ul').replaceChildren(...d.besar.map((b) => Object.assign(document.createElement('li'), { textContent: b })));
    };
    hari.forEach((h, i) => {
        h.addEventListener('click', () => pilih(h));
        h.addEventListener('keydown', (ev) => {
            const geser = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 }[ev.key];
            if (!geser || !hari[i + geser]) return;
            ev.preventDefault();
            hari[i + geser].focus();
        });
    });
})();
