// ============================================================
//  dashboard.js — TravelEase Dashboard Scripts
//  Handles Sidebar Toggles, Menu Active State, and Chart.js
// ============================================================

document.addEventListener("DOMContentLoaded", () => {
    // --- Sidebar Toggle ---
    const toggleBtn = document.getElementById("toggle-sidebar");
    const sidebar = document.getElementById("sidebar");

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener("click", () => {
            // On mobile screen, toggle 'active' class
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle("active");
            } else {
                // On desktop screen, toggle 'collapsed' class
                sidebar.classList.toggle("collapsed");
            }
        });
    }

    // Close sidebar on mobile when clicking outside
    document.addEventListener("click", (e) => {
        if (window.innerWidth <= 768 && sidebar && toggleBtn) {
            if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target) && sidebar.classList.contains("active")) {
                sidebar.classList.remove("active");
            }
        }
    });

    // --- Active State on Menu Click & Toast Notification ---
    const menuItems = document.querySelectorAll(".sidebar-menu .menu-item");
    menuItems.forEach(item => {
        item.addEventListener("click", function (e) {
            const href = this.getAttribute("href");
            if (href === "#" || href === "") {
                e.preventDefault();
                if (this.classList.contains("coming-soon")) {
                    const feature = this.getAttribute("data-feature") || "Fitur ini";
                    showToast(`Fitur "${feature}" sedang dikembangkan! Segera hadir. ✨`, "info");
                }
            }
        });
    });

    // --- Notification Bell Click ---
    const notifBell = document.querySelector(".notifications");
    if (notifBell) {
        notifBell.addEventListener("click", () => {
            showToast("Tidak ada notifikasi baru saat ini.", "info");
        });
    }

    // --- Profile Info Click -> Settings ---
    const profileInfo = document.querySelector(".profile-info");
    if (profileInfo) {
        profileInfo.style.cursor = "pointer";
        profileInfo.addEventListener("click", () => {
            window.location.href = "/settings";
        });
    }

    // --- Toast Notification Handler ---
    window.showToast = function(message, type = "info") {
        let container = document.getElementById("toast-container");
        if (!container) {
            // Create container if it doesn't exist
            container = document.createElement("div");
            container.id = "toast-container";
            container.className = "toast-container";
            document.body.appendChild(container);
        }

        const toast = document.createElement("div");
        toast.className = `toast toast-${type}`;
        
        let icon = '<i class="fa-solid fa-circle-info"></i>';
        if (type === "success") {
            icon = '<i class="fa-solid fa-circle-check"></i>';
        } else if (type === "warning") {
            icon = '<i class="fa-solid fa-triangle-exclamation"></i>';
        } else if (type === "error") {
            icon = '<i class="fa-solid fa-circle-xmark"></i>';
        }

        toast.innerHTML = `${icon} <span>${message}</span>`;
        container.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.classList.add("show");
        }, 10);

        // Animate out and remove
        setTimeout(() => {
            toast.classList.remove("show");
            setTimeout(() => {
                toast.remove();
            }, 400);
        }, 3500);
    }

    // --- Chart.js Data Visualization ---
    if (typeof Chart !== "undefined") {
        initializeCharts();
    } else {
        console.warn("Chart.js CDN is not loaded yet.");
    }
});

function initializeCharts() {
    // Colors matched with CSS Theme
    const colorBlue = "#3b82f6";
    const colorBlueLight = "rgba(59, 130, 246, 0.2)";
    const colorPurple = "#6366f1";
    const colorPurpleLight = "rgba(99, 102, 241, 0.2)";
    const colorEmerald = "#10b981";
    const colorAmber = "#f59e0b";

    // Load data from DOM elements (dynamic data from Laravel backend)
    const expenseDataEl = document.getElementById("expenseChartData");
    const ratioDataEl = document.getElementById("ratioChartData");

    let expenseLabels = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"];
    let expenseValues = [1.2, 0.8, 2.5, 1.5, 4.5, 3.2];
    
    let flightsCount = 12;
    let hotelsCount = 4;
    let toursCount = 2;

    if (expenseDataEl) {
        try {
            expenseLabels = JSON.parse(expenseDataEl.getAttribute("data-labels"));
            expenseValues = JSON.parse(expenseDataEl.getAttribute("data-values"));
        } catch (e) {
            console.error("Error parsing expense chart data:", e);
        }
    }

    if (ratioDataEl) {
        flightsCount = parseInt(ratioDataEl.getAttribute("data-flights")) || 0;
        hotelsCount = parseInt(ratioDataEl.getAttribute("data-hotels")) || 0;
        toursCount = parseInt(ratioDataEl.getAttribute("data-tours")) || 0;
    }

    // --- 1. Expense Trend Chart (Line Chart) ---
    const expenseCtx = document.getElementById("expenseChart");
    if (expenseCtx) {
        new Chart(expenseCtx.getContext("2d"), {
            type: "line",
            data: {
                labels: expenseLabels,
                datasets: [{
                    label: "Pengeluaran (Juta Rp)",
                    data: expenseValues,
                    borderColor: colorBlue,
                    backgroundColor: colorBlueLight,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: colorBlue,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 8,
                        titleFont: { family: "Outfit", size: 13, weight: "bold" },
                        bodyFont: { family: "Outfit", size: 12 },
                        backgroundColor: "#0f172a"
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { family: "Outfit", size: 11, weight: "500" },
                            color: "#64748b"
                        }
                    },
                    y: {
                        grid: {
                            color: "rgba(226, 232, 240, 0.5)",
                            drawBorder: false
                        },
                        ticks: {
                            font: { family: "Outfit", size: 11 },
                            color: "#64748b",
                            callback: function(value) {
                                return "Rp " + value + "Jt";
                            }
                        }
                    }
                }
            }
        });
    }

    // --- 2. Booking Ratio Chart (Doughnut Chart) ---
    const ratioCtx = document.getElementById("ratioChart");
    if (ratioCtx) {
        // If there's no data, show a placeholder
        const totalBookings = flightsCount + hotelsCount + toursCount;
        const finalData = totalBookings > 0 ? [flightsCount, hotelsCount, toursCount] : [1, 1, 1];
        const finalColors = totalBookings > 0 ? [colorBlue, colorAmber, colorEmerald] : ["#cbd5e1", "#cbd5e1", "#cbd5e1"];
        const finalLabels = totalBookings > 0 ? ["Penerbangan", "Hotel", "Wisata"] : ["Belum Ada Data", "Belum Ada Data", "Belum Ada Data"];

        new Chart(ratioCtx.getContext("2d"), {
            type: "doughnut",
            data: {
                labels: finalLabels,
                datasets: [{
                    data: finalData,
                    backgroundColor: finalColors,
                    borderWidth: 3,
                    borderColor: "#ffffff",
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: "bottom",
                        labels: {
                            font: { family: "Outfit", size: 12, weight: "500" },
                            color: "#64748b",
                            usePointStyle: true,
                            padding: 15
                        }
                    },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 8,
                        titleFont: { family: "Outfit", size: 13, weight: "bold" },
                        bodyFont: { family: "Outfit", size: 12 },
                        backgroundColor: "#0f172a"
                    }
                },
                cutout: "70%"
            }
        });
    }
}
