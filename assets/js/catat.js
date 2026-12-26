/* Mengirim peristiwa kunjungan ke catat.php. Yang dikirim hanya alamat halaman tanpa parameternya dan nama langkahnya. */
(() => {
    const kirim = (peristiwa, produk) => {
        const isi = JSON.stringify({ j: peristiwa, p: location.pathname, k: produk || '' });
        if (!navigator.sendBeacon?.('/catat.php', isi)) fetch('/catat.php', { method: 'POST', body: isi, keepalive: true }).catch(() => {});
    };
    const mulai = () => {
        kirim('buka');
        if (location.pathname === '/payment/kasera-result.php') {
            if (document.getElementById('hasil')) kirim('lunas', document.querySelector('.hw-jodoh') ? 'jodoh' : 'weton');
            return;
        }
        const bayar = document.querySelector('[data-kasera-payment-form]');
        if (!bayar) return;
        kirim('isi', bayar.dataset.produk);
        bayar.addEventListener('submit', () => kirim('bayar', bayar.dataset.produk), { once: true });
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulai); else mulai();
})();
