document.addEventListener("DOMContentLoaded", function () {

    // Toggle metode pembayaran
    const paymentButtons = document.querySelectorAll(".payment-btn");
    const qrisSection = document.getElementById("qris-section");

    paymentButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            paymentButtons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            if (btn.dataset.method === "qris") {
                qrisSection.style.display = "block";
            } else {
                qrisSection.style.display = "none";
            }
        });
    });

    // Kontrol jumlah item
    const minusBtns = document.querySelectorAll(".qty-btn.minus");
    const plusBtns = document.querySelectorAll(".qty-btn.plus");

    minusBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            const qtyValue = btn.nextElementSibling;
            let current = parseInt(qtyValue.textContent);
            if (current > 1) qtyValue.textContent = current - 1;
        });
    });

    plusBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            const qtyValue = btn.previousElementSibling;
            let current = parseInt(qtyValue.textContent);
            qtyValue.textContent = current + 1;
        });
    });

    // Upload bukti pembayaran (preview filename)
    const uploadInput = document.getElementById("bukti-upload");
    if (uploadInput) {
        uploadInput.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file) {
                alert(`Bukti pembayaran: ${file.name} berhasil diupload ✅`);
            }
        });
    }
});
