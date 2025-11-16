document.addEventListener("DOMContentLoaded", () => {

    const formatRupiah = (angka) =>
        "Rp " + angka.toLocaleString("id-ID");
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.content : "";


    // =====================================================
    // HITUNG TOTAL
    // =====================================================
    function hitungTotal() {

        // Jika keranjang kosong → skip
        if (!document.getElementById("subtotal")) return;

        let subtotal = 0;

        document.querySelectorAll(".keranjang-item").forEach(item => {
            let price = parseInt(item.querySelector(".item-price").dataset.price);
            let qty = parseInt(item.querySelector(".qty-value").textContent);
            subtotal += price * qty;
        });

        document.getElementById("subtotal").textContent = formatRupiah(subtotal);
        document.getElementById("total").textContent = formatRupiah(subtotal);
    }

    hitungTotal();


    // =====================================================
    // UPDATE QTY AJAX
    // =====================================================
    function updateQty(id, qty) {
        return fetch(`/dashboard/keranjang/update/${id}`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Content-Type": "application/json",
                "Accept": "application/json",
            },
            body: JSON.stringify({ qty })
        }).then(response => {
            if (!response.ok) {
                throw new Error("Gagal memperbarui jumlah.");
            }
            return response.json();
        });
    }

    function showError(message) {
        Swal.fire({
            icon: "error",
            title: "Terjadi Kesalahan",
            text: message || "Operasi gagal, silakan coba lagi.",
        });
    }


    // =====================================================
    // PLUS
    // =====================================================
    document.querySelectorAll(".btn-plus").forEach(btn => {
        btn.addEventListener("click", function () {

            let item = this.closest(".keranjang-item");
            let id = item.dataset.id;

            let qtySpan = item.querySelector(".qty-value");
            let currentQty = parseInt(qtySpan.textContent);
            let newQty = currentQty + 1;

            qtySpan.textContent = newQty;

            updateQty(id, newQty)
                .then(() => {
                    hitungTotal();
                })
                .catch(() => {
                    qtySpan.textContent = currentQty;
                    showError();
                });
        });
    });


    // =====================================================
    // MINUS
    // =====================================================
    document.querySelectorAll(".btn-minus").forEach(btn => {
        btn.addEventListener("click", function () {

            let item = this.closest(".keranjang-item");
            let id = item.dataset.id;

            let qtySpan = item.querySelector(".qty-value");
            let currentQty = parseInt(qtySpan.textContent);
            let newQty = Math.max(1, currentQty - 1);

            qtySpan.textContent = newQty;

            updateQty(id, newQty)
                .then(() => {
                    hitungTotal();
                })
                .catch(() => {
                    qtySpan.textContent = currentQty;
                    showError();
                });
        });
    });


    // =====================================================
    // HAPUS ITEM (POPUP)
    // =====================================================
    document.querySelectorAll(".btn-remove").forEach(btn => {

        btn.addEventListener("click", function () {

            let id = this.dataset.id;
            let itemCard = this.closest(".keranjang-item");

            Swal.fire({
                title: "Hapus item ini?",
                text: "Produk akan dihapus dari keranjang",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, hapus",
                cancelButtonText: "Batal"
            }).then((result) => {

                if (result.isConfirmed) {

                    fetch(`/dashboard/keranjang/hapus/${id}`, {
                        method: "DELETE",
                        headers: {
                            "X-CSRF-TOKEN": csrfToken,
                            "Accept": "application/json",
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error("Gagal menghapus item.");
                        }
                        return response.json();
                    })
                    .then(() => {

                        itemCard.style.transition = "all .3s";
                        itemCard.style.opacity = "0";
                        itemCard.style.transform = "translateX(-30px)";

                        setTimeout(() => {
                            itemCard.remove();
                            hitungTotal();

                            // Refresh jika keranjang jadi kosong
                            if (document.querySelectorAll(".keranjang-item").length === 0) {
                                location.reload();
                            }

                        }, 300);

                        Swal.fire({
                            icon: "success",
                            title: "Dihapus!",
                            text: "Item telah dihapus dari keranjang.",
                            timer: 1200,
                            showConfirmButton: false
                        });
                    })
                    .catch(() => {
                        showError();
                    });
                }
            });
        });
    });
});
