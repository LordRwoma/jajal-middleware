document.addEventListener("DOMContentLoaded", () => {

    // =========================
    // ELEMENT SELECTOR
    // =========================
    const selectVariasi = document.getElementById("variasi");
    const selectBahanIsi = document.getElementById("bahan_isi");
    const selectBahanCover = document.getElementById("bahan_cover");
    const selectWarna = document.getElementById("warna");

    const jumlahInput = document.getElementById("jumlah");
    const btnPlus = document.getElementById("plus");
    const btnMinus = document.getElementById("minus");

    const fileInput = document.getElementById("file");

    const totalElement = document.getElementById("total");

    // =========================
    // FUNGSI AMBIL HARGA
    // =========================
    function getHargaVariasi() {
        return selectVariasi
            ? parseInt(selectVariasi.selectedOptions[0].dataset.harga)
            : 0;
    }

    function getHargaBahanIsi() {
        return selectBahanIsi
            ? parseInt(selectBahanIsi.selectedOptions[0].dataset.harga)
            : 0;
    }

    function getHargaBahanCover() {
        return selectBahanCover
            ? parseInt(selectBahanCover.selectedOptions[0].dataset.harga)
            : 0;
    }

    function getHargaWarna() {
        return selectWarna
            ? parseInt(selectWarna.selectedOptions[0].dataset.harga)
            : 0;
    }

    // =========================
    // HITUNG TOTAL
    // =========================
    function hitungTotal() {
        const variasi = getHargaVariasi();
        const bahanIsi = getHargaBahanIsi();
        const bahanCover = getHargaBahanCover();
        const warna = getHargaWarna();
        const jumlah = parseInt(jumlahInput.value);

        const total = (variasi + bahanIsi + bahanCover + warna) * jumlah;

        totalElement.textContent = "Rp " + total.toLocaleString("id-ID");
    }

    // =========================
    // EVENT PERUBAHAN DROPDOWN
    // =========================
    if (selectVariasi) selectVariasi.addEventListener("change", hitungTotal);
    if (selectBahanIsi) selectBahanIsi.addEventListener("change", hitungTotal);
    if (selectBahanCover) selectBahanCover.addEventListener("change", hitungTotal);
    if (selectWarna) selectWarna.addEventListener("change", hitungTotal);

    // =========================
    // JUMLAH (+ / -)
    // =========================
    btnPlus.addEventListener("click", () => {
        jumlahInput.value = parseInt(jumlahInput.value) + 1;
        hitungTotal();
    });

    btnMinus.addEventListener("click", () => {
        const current = parseInt(jumlahInput.value);
        if (current > 1) {
            jumlahInput.value = current - 1;
            hitungTotal();
        }
    });

    jumlahInput.addEventListener("input", () => {
        if (jumlahInput.value < 1) jumlahInput.value = 1;
        hitungTotal();
    });

    // =========================
    // AUTO HITUNG HALAMAN PDF
    // =========================
    if (fileInput) {
        fileInput.addEventListener("change", async function () {
            const file = this.files[0];
            if (!file) return;

            if (file.type !== "application/pdf") {
                alert("File harus PDF!");
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                const pdfData = e.target.result;

                // hitung jumlah halaman dari PDF
                countPdfPages(pdfData).then((halaman) => {
                    jumlahInput.value = halaman;
                    hitungTotal();
                });
            };
            reader.readAsArrayBuffer(file);
        });
    }

    // =========================
    // PDF PAGE COUNTER
    // =========================
    async function countPdfPages(data) {
        try {
            const pdf = await pdfjsLib.getDocument({ data }).promise;
            return pdf.numPages;
        } catch (error) {
            console.error("Gagal membaca PDF:", error);
            return 1;
        }
    }


    // =========================
    // INISIAL HITUNG
    // =========================
    hitungTotal();
});


