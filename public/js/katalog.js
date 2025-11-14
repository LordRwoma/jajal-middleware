document.addEventListener('DOMContentLoaded', function () {
    // Efek tombol kategori (kalau nanti ada kategori tambahan)
    const kategoriButtons = document.querySelectorAll('.kategori-btn');
    kategoriButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            kategoriButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    // Tombol "Beli"
    const cartButtons = document.querySelectorAll('.btn-cart');
    cartButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault(); // biar ga langsung redirect dulu

            // Efek visual tombol beli
            btn.textContent = ' Dibeli';
            btn.style.background = '#10b981';

            // Setelah 0.5 detik, ubah lagi dan redirect ke halaman checkout
            setTimeout(() => {
                btn.textContent = 'Beli';
                btn.style.background = '#4A7BA7';

                const target = btn.getAttribute('href');
                if (target && target !== 'null') {
                    window.location.href = target; // arahkan ke route beli
                } else {
                    console.warn("⚠️ Tombol ini belum punya link (href)!");
                }
            }, 500);
        });
    });
});
