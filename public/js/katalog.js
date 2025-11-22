document.addEventListener("DOMContentLoaded", () => {

    // =========================
    // LOAD VARIAN PRODUK
    // =========================
    window.loadVarian = function(idProduk) {
        const produkInput = document.getElementById("modalProdukID");
        const select = document.getElementById("modalVarianSelect");

        if (!produkInput || !select) return;

        produkInput.value = idProduk;
        select.innerHTML = `<option value="">Memuat...</option>`;

        fetch("/product/varian/" + idProduk)
            .then(res => res.json())
            .then(data => {
                select.innerHTML = "";

                if (!data || data.length === 0) {
                    select.innerHTML = `<option value="">Tidak ada varian</option>`;
                    return;
                }

                data.forEach(v => {
                    const harga = Number(v.harga || 0).toLocaleString("id-ID");
                    select.innerHTML += `
                        <option value="${v.id_varian}">
                            ${v.nama_varian} - Rp ${harga}
                        </option>
                    `;
                });
            })
            .catch(() => {
                select.innerHTML = `<option value="">Gagal memuat varian</option>`;
            });
    };

    // =========================
    // POPUP CONFIRM + SUCCESS
    // =========================
    const form = document.getElementById("formProdukKeranjang");

    if (form) {
        form.addEventListener("submit", function(e) {
            e.preventDefault();

            const varianSelect = document.getElementById("modalVarianSelect");
            const qtyInput = document.getElementById("modalQty");

            if (!varianSelect || !varianSelect.value) {
                Swal.fire({
                    title: "Varian belum dipilih",
                    text: "Pilih varian dulu ya.",
                    icon: "warning",
                    confirmButtonText: "Oke"
                });
                return;
            }

            if (!qtyInput || parseInt(qtyInput.value) < 1) {
                qtyInput.value = 1;
            }

            Swal.fire({
                title: "Tambah ke keranjang?",
                text: "Yakin mau menambahkan produk ini?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Ya, tambah",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Berhasil!",
                        text: "Produk ditambahkan ke keranjang.",
                        icon: "success",
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        form.submit();
                    });
                }
            });
        });
    }

});