document.addEventListener("DOMContentLoaded", function () {

    // Toggle metode pembayaran
    const paymentButtons = document.querySelectorAll(".payment-btn");
    const paymentMethodInput = document.getElementById("payment_method_input");
    const qrisSection = document.getElementById("qris-section");
    const paymentProofInput = document.getElementById("bukti-upload");
    const form = document.querySelector("form");
    const clientErrorBox = document.getElementById("client-error-box");

    paymentButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            paymentButtons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            if (btn.dataset.method === "qris") {
                qrisSection.style.display = "block";
                if (paymentMethodInput) paymentMethodInput.value = "qris";
                if (paymentProofInput) paymentProofInput.required = true;
            } else {
                qrisSection.style.display = "none";
                if (paymentMethodInput) paymentMethodInput.value = "cash";
                if (paymentProofInput) paymentProofInput.required = false;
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

    // Upload bukti pembayaran (preview filename) + clear error
    const uploadInput = document.getElementById("bukti-upload");
    if (uploadInput) {
        uploadInput.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file) {
                alert(`Bukti pembayaran: ${file.name} berhasil diupload ✅.`);
                if (clientErrorBox) clientErrorBox.style.display = "none";
            }
        });
    }

    // Validasi submit form (client-side)
    if (form) {
        form.addEventListener("submit", (e) => {
            const errors = [];
            const nameInput = form.querySelector("[name='customer_name']");
            const phoneInput = form.querySelector("[name='customer_phone']");
            const method = paymentMethodInput ? paymentMethodInput.value : "cash";

            if (nameInput && !nameInput.value.trim()) {
                errors.push("Nama lengkap wajib diisi.");
            }
            if (phoneInput && !phoneInput.value.trim()) {
                errors.push("Nomor HP wajib diisi.");
            }
            if (method === "qris") {
                if (!paymentProofInput || !paymentProofInput.files || paymentProofInput.files.length === 0) {
                    errors.push("Bukti pembayaran QRIS wajib diupload.");
                }
            }

            if (errors.length && clientErrorBox) {
                e.preventDefault();
                clientErrorBox.innerHTML = "<ul><li>" + errors.join("</li><li>") + "</li></ul>";
                clientErrorBox.style.display = "block";
                clientErrorBox.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        });
    }
});
