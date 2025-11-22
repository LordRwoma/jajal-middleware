document.addEventListener("DOMContentLoaded", () => {

    // =========================
    // ELEMENTS
    // =========================
    const selectVariasi = document.getElementById("variasi");

    const selectBahanIsi = document.getElementById("bahan_isi");
    const selectBahanCover = document.getElementById("bahan_cover");

    const selectBahanSingle = document.getElementById("bahan_single");

    const selectWarna = document.getElementById("warna");

    const jumlahInput = document.getElementById("jumlah");
    const btnPlus = document.getElementById("plus");
    const btnMinus = document.getElementById("minus");

    const totalElement = document.getElementById("total");
    const inputPageCount = document.getElementById("input_page_count");

    const fileInput = document.getElementById("file");
    const fileError = document.getElementById("file-error");
    const infoHalaman = document.getElementById("info-halaman");
    const jumlahHalamanText = document.getElementById("jumlah-halaman-text");
    const pageCountInput = document.getElementById("input_page_count");

    let jumlahHalamanPDF = 1;


    // =========================
    // SYNC HIDDEN INPUTS (WAJIB)
    // =========================
    function syncHidden() {
        if (selectVariasi) {
            document.getElementById("input_variasi").value = selectVariasi.value;
        }

        // Buku → isi + cover
        if (selectBahanIsi && selectBahanCover) {
            document.getElementById("input_bahan_isi").value = selectBahanIsi.value;
            document.getElementById("input_bahan_cover").value = selectBahanCover.value;
        }

        // Non buku → single
        if (selectBahanSingle) {
            document.getElementById("input_bahan_isi").value = selectBahanSingle.value;
            document.getElementById("input_bahan_cover").value = "";
        }

        if (selectWarna) {
            document.getElementById("input_warna").value = selectWarna.value;
        }

        document.getElementById("input_qty").value = jumlahInput.value;
        if (inputPageCount) {
            inputPageCount.value = jumlahHalamanPDF;
        }
    }


    // =========================
    // GET HARGA
    // =========================
    const getHargaVariasi = () =>
        selectVariasi ? parseInt(selectVariasi.selectedOptions[0].dataset.harga) : 0;

    const getHargaBahanIsi = () => {
        if (selectBahanIsi) return parseInt(selectBahanIsi.selectedOptions[0].dataset.harga);
        if (selectBahanSingle) return parseInt(selectBahanSingle.selectedOptions[0].dataset.harga);
        return 0;
    };

    const getHargaBahanCover = () =>
        selectBahanCover ? parseInt(selectBahanCover.selectedOptions[0].dataset.harga) : 0;

    const getHargaWarna = () =>
        selectWarna ? parseInt(selectWarna.selectedOptions[0].dataset.harga) : 0;


    // =========================
    // HITUNG TOTAL
    // =========================
    function hitungTotal() {

        const variasi = getHargaVariasi();
        const isi = getHargaBahanIsi();
        const cover = getHargaBahanCover();
        const warna = getHargaWarna();
        const qty = parseInt(jumlahInput.value);

        const hargaPerLembar = variasi + isi + cover + warna;

        const total = hargaPerLembar * jumlahHalamanPDF * qty;

        totalElement.textContent = "Rp " + total.toLocaleString("id-ID");

        // hidden harus ikut berubah
        syncHidden();
    }


    // =========================
    // LISTENERS (VALUE CHANGE)
    // =========================
    if (selectVariasi) selectVariasi.addEventListener("change", () => { hitungTotal(); });
    if (selectBahanIsi) selectBahanIsi.addEventListener("change", () => { hitungTotal(); });
    if (selectBahanCover) selectBahanCover.addEventListener("change", () => { hitungTotal(); });
    if (selectBahanSingle) selectBahanSingle.addEventListener("change", () => { hitungTotal(); });
    if (selectWarna) selectWarna.addEventListener("change", () => { hitungTotal(); });


    // =========================
    // QTY BUTTONS
    // =========================
    btnPlus.addEventListener("click", () => {
        jumlahInput.value = parseInt(jumlahInput.value) + 1;
        hitungTotal();
    });

    btnMinus.addEventListener("click", () => {
        if (jumlahInput.value > 1) {
            jumlahInput.value = parseInt(jumlahInput.value) - 1;
            hitungTotal();
        }
    });

    jumlahInput.addEventListener("input", () => {
        if (jumlahInput.value < 1) jumlahInput.value = 1;
        hitungTotal();
    });


    // =========================
    // PDF PAGE COUNTER
    // =========================
    if (fileInput) {
        fileInput.addEventListener("change", async function () {
            if (fileError) fileError.style.display = "none";
            const file = this.files[0];

            if (!file) {
                jumlahHalamanPDF = 1;
                infoHalaman.style.display = "none";
                if (inputPageCount) inputPageCount.value = jumlahHalamanPDF;
                hitungTotal();
                return;
            }

            if (file.type !== "application/pdf") {
                jumlahHalamanPDF = 1;
                infoHalaman.style.display = "none";
                if (inputPageCount) inputPageCount.value = jumlahHalamanPDF;
                hitungTotal();
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                const pdfData = e.target.result;

                countPdfPages(pdfData).then((pages) => {
                    jumlahHalamanPDF = pages;
                    jumlahHalamanText.textContent = pages;
                    infoHalaman.style.display = "block";
                    if (inputPageCount) inputPageCount.value = jumlahHalamanPDF;
                    hitungTotal();
                });
            };

            reader.readAsArrayBuffer(file);
        });
    }

    // =========================
    // CLIENT VALIDATION FILE
    // =========================
    const form = document.querySelector("form");
    if (form && fileInput) {
        form.addEventListener("submit", (e) => {
            if (!fileInput.files || fileInput.files.length === 0) {
                e.preventDefault();
                if (fileError) fileError.style.display = "block";
                fileInput.focus();
            }
        });
    }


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
// POPUP CONFIRM + SUCCESS
// =========================
const formKeranjang = document.getElementById("formKeranjang");

    if (formKeranjang) {
        formKeranjang.addEventListener("submit", function (e) {
            e.preventDefault(); // tahan submit dulu

            // pastiin hidden inputs terbaru
            syncHidden();
            hitungTotal();

            Swal.fire({
                title: "Tambah ke keranjang?",
                text: "Pastikan pilihan ukuran/bahan/warna sudah sesuai ya.",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Ya, tambah",
                cancelButtonText: "Batal",
                reverseButtons: true,
                customClass: {
                    popup: "swal-popup",
                    confirmButton: "swal-confirm",
                    cancelButton: "swal-cancel",
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Berhasil!",
                        text: "Item ditambahkan ke keranjang.",
                        icon: "success",
                        timer: 1200,
                        showConfirmButton: false,
                        customClass: { popup: "swal-popup" }
                    }).then(() => {
                        formKeranjang.submit(); // lanjut submit beneran
                    });
                }
            });
        });
    }

    // =========================
    // AWAL LOAD
    // =========================
    syncHidden();
    hitungTotal();
});
