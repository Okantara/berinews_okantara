document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById("imageInput");
    const container = document.getElementById("previewContainer");
    const modal = document.getElementById("imageModal");
    const modalImage = document.getElementById("modalImage");
    const closeModal = document.getElementById("closeModal");

    let allFiles = [];
    let isZoomOpen = false;

    // =====================
    // 1. PILIH FILE
    // =====================
    input.addEventListener("change", function () {
        const newFiles = Array.from(input.files);
        allFiles = [...allFiles, ...newFiles];
        render();
    });

    // =====================
    // 2. RENDER PREVIEW
    // =====================
    function render() {
        container.innerHTML = "";

        allFiles.forEach((file, index) => {
            const reader = new FileReader();

            reader.onload = function (e) {
                const wrapper = document.createElement("div");
                wrapper.className = "relative group h-24";

                const imgSrc = e.target.result;

                wrapper.innerHTML = `
                    <img src="${imgSrc}"
                         class="w-full h-full object-cover rounded border cursor-pointer hover:opacity-80 transition">

                    <button type="button"
                            data-index="${index}"
                            class="delete-btn absolute top-1 right-1 bg-red-600 text-white w-6 h-6 flex items-center justify-center rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-opacity">
                        ✕
                    </button>
                `;

                // klik gambar → zoom
                wrapper.querySelector("img").addEventListener("click", () => {
                    modalImage.src = imgSrc;
                    modal.classList.replace("hidden", "flex");
                    isZoomOpen = true;
                });

                container.appendChild(wrapper);
            };

            reader.readAsDataURL(file);
        });

        syncInput();
    }

    // =====================
    // 3. HAPUS GAMBAR
    // =====================
    container.addEventListener("click", function (e) {
        const btn = e.target.closest(".delete-btn");
        if (!btn) return;

        const index = Number(btn.dataset.index);

        allFiles.splice(index, 1);
        render();
    });

    // =====================
    // 4. SYNC INPUT FILE
    // =====================
    function syncInput() {
        const dt = new DataTransfer();
        allFiles.forEach((file) => dt.items.add(file));
        input.files = dt.files;
    }

    // =====================
    // 5. MODAL CONTROL
    // =====================
    const hideModal = () => {
        modal.classList.replace("flex", "hidden");
        modalImage.src = "";
        isZoomOpen = false;
    };

    closeModal?.addEventListener("click", hideModal);

    modal.addEventListener("click", (e) => {
        if (e.target === modal) hideModal();
    });

    modalImage.addEventListener("click", function () {
        if (isZoomOpen) hideModal();
    });
});
