// ============================================================
//  tickets.js — TravelEase Tickets Page Scripts
//  Handles Boarding Pass Modal Popups and Details Rendering
// ============================================================

document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("ticketDetailModal");
    const closeBtn = document.getElementById("boardingClose");
    const detailBtns = document.querySelectorAll(".btn-ticket-detail");

    const boardingPassengerName = document.getElementById("boardingPassengerName");
    const boardingTravelDate = document.getElementById("boardingTravelDate");
    const boardingTravelersCount = document.getElementById("boardingTravelersCount");
    const boardingStatus = document.getElementById("boardingStatus");
    const boardingCode = document.getElementById("boardingCode");
    const boardingSeat = document.getElementById("boardingSeat");
    const boardingTotalPaid = document.getElementById("boardingTotalPaid");
    const boardingBarcodeText = document.getElementById("boardingBarcodeText");
    const boardingType = document.getElementById("boardingType");

    const airportSrc = document.getElementById("airportSrc");
    const airportDest = document.getElementById("airportDest");
    const airportDestCity = document.getElementById("airportDestCity");
    const boardingPassCard = document.querySelector(".boarding-pass");

    // Mapping destinations to airport codes and city names
    const airportMap = {
        "raja ampat": { code: "SOQ", city: "Sorong" },
        "gunung bromo": { code: "SUB", city: "Surabaya" },
        "candi borobudur": { code: "YIA", city: "Yogyakarta" },
        "pulau komodo": { code: "LBJ", city: "Labuan Bajo" },
        "nusa penida": { code: "DPS", city: "Denpasar" },
        "kawah ijen": { code: "BWX", city: "Banyuwangi" },
        "bali, indonesia": { code: "DPS", city: "Bali" },
        "tokyo, jepang": { code: "HND", city: "Tokyo" },
        "lombok, indonesia": { code: "LOP", city: "Lombok" }
    };

    detailBtns.forEach(btn => {
        btn.addEventListener("click", function() {
            const id = this.getAttribute("data-id");
            const destination = this.getAttribute("data-destination");
            const date = this.getAttribute("data-date");
            const travelers = this.getAttribute("data-travelers");
            const total = this.getAttribute("data-total");
            const name = this.getAttribute("data-name");
            const type = this.getAttribute("data-type");
            const status = this.getAttribute("data-status");

            // 1. Populate Passenger & Booking info
            boardingPassengerName.textContent = name;
            boardingTravelDate.textContent = date;
            boardingTravelersCount.textContent = `${travelers} Orang`;
            boardingTotalPaid.textContent = total;

            // Type Label
            if (type === "Flight") {
                boardingType.textContent = "BOARDING PASS";
                boardingSeat.previousElementSibling.textContent = "NOMOR KURSI";
                boardingSeat.textContent = `ZONE-A / A-${(id * 3) % 28 + 1}`;
            } else if (type === "Hotel") {
                boardingType.textContent = "HOTEL VOUCHER";
                boardingSeat.previousElementSibling.textContent = "NOMOR KAMAR";
                boardingSeat.textContent = `KAMAR ${200 + parseInt(id) * 7}`;
            } else {
                boardingType.textContent = "TOUR VOUCHER";
                boardingSeat.previousElementSibling.textContent = "NOMOR ARMADA";
                boardingSeat.textContent = `BUS B-${(id % 4) + 1}`;
            }

            // Status Label
            if (status === "success") {
                boardingStatus.textContent = "ACTIVE";
                boardingStatus.style.color = "var(--accent-emerald)";
                if (boardingPassCard) boardingPassCard.classList.remove("cancelled-ticket");
            } else {
                boardingStatus.textContent = "CANCELLED";
                boardingStatus.style.color = "var(--accent-rose)";
                if (boardingPassCard) boardingPassCard.classList.add("cancelled-ticket");
            }

            // Booking Code & Barcode
            const paddedId = id.padStart(4, "0");
            const code = `TE-${paddedId}-${type.substring(0,2).toUpperCase()}`;
            boardingCode.textContent = code;
            boardingBarcodeText.textContent = code.replace(/-/g, "");

            // Airport Codes Resolution
            const cleanDest = destination.toLowerCase().trim();
            let destCode = "DPS";
            let destCity = "Bali";

            // Find matching airport code from mapping
            for (const key in airportMap) {
                if (cleanDest.includes(key)) {
                    destCode = airportMap[key].code;
                    destCity = airportMap[key].city;
                    break;
                }
            }

            airportSrc.textContent = "CGK";
            airportDest.textContent = destCode;
            airportDestCity.textContent = destCity;

            // Show Modal
            if (modal) {
                modal.classList.add("open");
            }
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener("click", () => {
            if (modal) modal.classList.remove("open");
        });
    }

    if (modal) {
        modal.addEventListener("click", (e) => {
            if (e.target === modal) {
                modal.classList.remove("open");
            }
        });
    }
});
