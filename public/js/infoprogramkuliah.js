document.addEventListener("DOMContentLoaded", function () {
    const selectJenjang = document.getElementById("jenjang");
    const selectJurusan = document.getElementById("jurusan");
    const searchInput = document.getElementById("searchJurusan");
    const clearBtn = document.getElementById("clearSearch");
    const previewText = document.getElementById("previewText");
    const btnReset = document.getElementById("btnReset");

    // Simpan struktur asli optgroup & option untuk keperluan filter pencarian
    const originalGroups = Array.from(
        selectJurusan.querySelectorAll("optgroup"),
    ).map((group) => {
        return {
            label: group.label,
            options: Array.from(group.querySelectorAll("option")).map(
                (opt) => ({
                    value: opt.value,
                    text: opt.textContent.trim(),
                }),
            ),
        };
    });

    // Update teks pratinjau
    function updatePreview() {
        const jVal = selectJenjang.value;
        const jurVal = selectJurusan.value;

        if (jVal && jurVal) {
            previewText.textContent = `${jVal} - ${jurVal}`;
        } else if (jVal) {
            previewText.textContent = `${jVal} - (Pilih jurusan...)`;
        } else if (jurVal) {
            previewText.textContent = `(Pilih jenjang...) - ${jurVal}`;
        } else {
            previewText.textContent = "Belum ada pilihan";
        }
    }

    // Filter dropdown jurusan berdasarkan input pencarian
    function filterJurusan(keyword) {
        const term = keyword.toLowerCase().trim();
        const currentSelected = selectJurusan.value;

        // Bersihkan isi select kecuali placeholder pertama
        selectJurusan.innerHTML =
            '<option value="" disabled selected>-- Pilih Jurusan Perkuliahan --</option>';

        let matchCount = 0;

        originalGroups.forEach((group) => {
            const matchedOptions = group.options.filter(
                (opt) =>
                    opt.text.toLowerCase().includes(term) ||
                    group.label.toLowerCase().includes(term),
            );

            if (matchedOptions.length > 0) {
                const optgroupEl = document.createElement("optgroup");
                optgroupEl.label = group.label;

                matchedOptions.forEach((opt) => {
                    const optionEl = document.createElement("option");
                    optionEl.value = opt.value;
                    optionEl.textContent = opt.text;
                    if (opt.value === currentSelected) {
                        optionEl.selected = true;
                    }
                    optgroupEl.appendChild(optionEl);
                    matchCount++;
                });

                selectJurusan.appendChild(optgroupEl);
            }
        });

        if (matchCount === 0) {
            const emptyOpt = document.createElement("option");
            emptyOpt.disabled = true;
            emptyOpt.textContent = `Jurusan "${keyword}" tidak ditemukan`;
            selectJurusan.appendChild(emptyOpt);
        } else if (term !== "" && matchCount === 1) {
            // Otomatis pilih jika hanya ada 1 hasil yang cocok
            selectJurusan.selectedIndex = 1;
        }

        clearBtn.style.display = term.length > 0 ? "block" : "none";
        updatePreview();
    }

    searchInput.addEventListener("input", function () {
        filterJurusan(this.value);
    });

    clearBtn.addEventListener("click", function () {
        searchInput.value = "";
        filterJurusan("");
        searchInput.focus();
    });

    selectJenjang.addEventListener("change", updatePreview);
    selectJurusan.addEventListener("change", updatePreview);

    btnReset.addEventListener("click", function () {
        setTimeout(() => {
            searchInput.value = "";
            filterJurusan("");
            previewText.textContent = "Belum ada pilihan";
        }, 10);
    });

    // Inisialisasi pratinjau saat halaman dimuat
    updatePreview();
});
