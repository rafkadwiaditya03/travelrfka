// ============================================================
//  explore.js — TravelEase Explore Page Scripts
//  Handles Search, Category Filters, Modals, & Booking Counter
// ============================================================

document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("searchInput");
    const tagButtons = document.querySelectorAll(".tag-btn");
    const destCards = document.querySelectorAll(".dest-card");
    const emptyState = document.getElementById("emptyState");

    let currentCategory = "all";
    let searchQuery = "";

    // --- 1. Search & Filter logic ---
    function filterDestinations() {
        let visibleCount = 0;

        destCards.forEach(card => {
            const title = card.querySelector("h3").textContent.toLowerCase();
            const category = card.getAttribute("data-category");

            const matchesSearch = title.includes(searchQuery);
            const matchesCategory = currentCategory === "all" || category === currentCategory;

            if (matchesSearch && matchesCategory) {
                card.style.display = "flex";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        if (visibleCount === 0) {
            emptyState.style.display = "block";
        } else {
            emptyState.style.display = "none";
        }
    }

    if (searchInput) {
        searchInput.addEventListener("input", (e) => {
            searchQuery = e.target.value.toLowerCase().trim();
            filterDestinations();
        });
    }

    tagButtons.forEach(btn => {
        btn.addEventListener("click", function() {
            tagButtons.forEach(b => b.classList.remove("active"));
            this.classList.add("active");

            currentCategory = this.getAttribute("data-category");
            filterDestinations();
        });
    });


    // --- 2. Booking Modal Details ---
    const bookingModal = document.getElementById("bookingModal");
    const modalClose = document.getElementById("modalClose");
    const detailButtons = document.querySelectorAll(".btn-detail");

    const modalTitle = document.getElementById("modalTitle");
    const modalLocation = document.getElementById("modalLocation");
    const modalImage = document.getElementById("modalImage");
    const modalDesc = document.getElementById("modalDesc");
    const modalRating = document.getElementById("modalRating");
    const pricePerPersonEl = document.getElementById("pricePerPerson");
    const totalPriceEl = document.getElementById("totalPrice");
    const travelersInput = document.getElementById("travelersCount");

    const btnMinus = document.getElementById("btnMinus");
    const btnPlus = document.getElementById("btnPlus");

    let currentUnitPrice = 0;
    let selectedTitle = "";

    function formatRupiah(number) {
        return "Rp " + new Intl.NumberFormat("id-ID").format(number);
    }

    function updatePrice() {
        const count = parseInt(travelersInput.value, 10) || 1;
        const total = currentUnitPrice * count;
        pricePerPersonEl.textContent = formatRupiah(currentUnitPrice);
        totalPriceEl.textContent = formatRupiah(total);
    }

    detailButtons.forEach(btn => {
        btn.addEventListener("click", function() {
            // Load dynamic data attributes
            selectedTitle = this.getAttribute("data-title");
            const location = this.getAttribute("data-location");
            const image = this.getAttribute("data-image");
            const desc = this.getAttribute("data-desc");
            const rating = this.getAttribute("data-rating");
            currentUnitPrice = parseInt(this.getAttribute("data-price"), 10) || 0;

            // Populate Modal
            modalTitle.textContent = selectedTitle;
            modalLocation.innerHTML = `<i class="fa-solid fa-location-dot"></i> ${location}`;
            modalImage.src = image;
            modalImage.alt = selectedTitle;
            modalDesc.textContent = desc;
            modalRating.innerHTML = `<i class="fa-solid fa-star text-amber"></i> ${rating}`;

            // Reset counter to 1
            travelersInput.value = 1;
            updatePrice();

            // Open Modal
            bookingModal.classList.add("open");
        });
    });

    if (modalClose) {
        modalClose.addEventListener("click", () => {
            bookingModal.classList.remove("open");
        });
    }

    // Close modal when clicking on overlay background
    if (bookingModal) {
        bookingModal.addEventListener("click", (e) => {
            if (e.target === bookingModal) {
                bookingModal.classList.remove("open");
            }
        });
    }

    // --- 3. Counter increment / decrement ---
    if (btnMinus && travelersInput) {
        btnMinus.addEventListener("click", () => {
            let count = parseInt(travelersInput.value, 10) || 1;
            if (count > 1) {
                travelersInput.value = count - 1;
                updatePrice();
            }
        });
    }

    if (btnPlus && travelersInput) {
        btnPlus.addEventListener("click", () => {
            let count = parseInt(travelersInput.value, 10) || 1;
            if (count < 10) {
                travelersInput.value = count + 1;
                updatePrice();
            }
        });
    }

    // --- 4. Submit Booking Action ---
    window.submitBooking = function() {
        const tokenEl = document.querySelector('meta[name="csrf-token"]');
        const token = tokenEl ? tokenEl.getAttribute('content') : "";
        const bookingDate = document.getElementById("bookingDate").value;
        const travelersCount = parseInt(travelersInput.value, 10) || 1;
        const price = currentUnitPrice;
        const destination = selectedTitle;
        const image_url = modalImage.src;

        const btnSubmitBook = document.getElementById("btnSubmitBook");
        if (btnSubmitBook) {
            btnSubmitBook.disabled = true;
            btnSubmitBook.textContent = "MEMPROSES PEMESANAN...";
        }

        fetch('/book', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                destination: destination,
                image_url: image_url,
                price: price,
                travelers: travelersCount,
                date: bookingDate,
                type: 'Tour'
            })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                if (typeof window.showToast === "function") {
                    window.showToast(data.message, "success");
                }
                
                // Update Wallet Balance in UI
                const balanceEl = document.getElementById("userWalletBalanceText");
                const balanceCard = document.getElementById("exploreWalletCard");
                if (balanceEl) {
                    balanceEl.textContent = "Rp " + new Intl.NumberFormat("id-ID").format(data.new_balance);
                }
                if (balanceCard) {
                    balanceCard.setAttribute("data-balance", data.new_balance);
                }

                // Close modal
                bookingModal.classList.remove("open");
            } else {
                if (typeof window.showToast === "function") {
                    window.showToast(data.message, "warning");
                }
            }
        })
        .catch(error => {
            console.error("Booking error:", error);
            const errMsg = error.message || "Gagal menghubungkan ke server untuk melakukan pemesanan.";
            if (typeof window.showToast === "function") {
                window.showToast(errMsg, "error");
            }
        })
        .finally(() => {
            if (btnSubmitBook) {
                btnSubmitBook.disabled = false;
                btnSubmitBook.textContent = "KONFIRMASI PEMESANAN";
            }
        });
    };
});
