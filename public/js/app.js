// Enhanced JavaScript for dynamic interactions and responsiveness
document.addEventListener("DOMContentLoaded", function () {
    // Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById("mobileMenuToggle");
    const sidebar = document.getElementById("sidebar");
    const sidebarClose = document.getElementById("sidebarClose");
    const mobileOverlay = document.getElementById("mobileOverlay");

    // Global Search
    const globalSearch = document.getElementById("globalSearch");

    if (globalSearch) {
        globalSearch.addEventListener("keyup", function (e) {
            const searchTerm = e.target.value.toLowerCase();

            // If ESC is pressed, clear search
            if (e.key === "Escape") {
                e.target.value = "";
                searchTerm = "";
            }

            // If Enter is pressed, perform search
            if (e.key === "Enter" && searchTerm.length > 2) {
                // Redirect to items page with search parameter
                window.location.href = `/items?search=${encodeURIComponent(searchTerm)}`;
            }
        });
    }

    // Keyboard Shortcuts Modal
    const shortcutsModal = document.getElementById("shortcutsModal");
    const shortcutsHelp = document.getElementById("shortcutsHelp");
    const shortcutsModalClose = document.getElementById("shortcutsModalClose");
    const shortcutsModalClose2 = document.getElementById(
        "shortcutsModalClose2",
    );

    function showShortcutsModal() {
        if (shortcutsModal) {
            shortcutsModal.classList.add("show");
            document.body.style.overflow = "hidden";
        }
    }

    function hideShortcutsModal() {
        if (shortcutsModal) {
            shortcutsModal.classList.remove("show");
            document.body.style.overflow = "";
        }
    }

    if (shortcutsHelp) {
        shortcutsHelp.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            showShortcutsModal();
        });
    }

    if (shortcutsModalClose) {
        shortcutsModalClose.addEventListener("click", hideShortcutsModal);
    }

    if (shortcutsModalClose2) {
        shortcutsModalClose2.addEventListener("click", hideShortcutsModal);
    }

    // Close modal when clicking outside
    if (shortcutsModal) {
        shortcutsModal.addEventListener("click", function (e) {
            if (e.target === shortcutsModal) {
                hideShortcutsModal();
            }
        });
    }

    function openSidebar() {
        sidebar.classList.add("open");
        mobileOverlay.classList.add("show");
        document.body.style.overflow = "hidden";
    }

    function closeSidebar() {
        sidebar.classList.remove("open");
        mobileOverlay.classList.remove("show");
        document.body.style.overflow = "";
    }

    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener("click", openSidebar);
    }

    if (sidebarClose) {
        sidebarClose.addEventListener("click", closeSidebar);
    }

    if (mobileOverlay) {
        mobileOverlay.addEventListener("click", closeSidebar);
    }

    // Notification Dropdown
    const notificationBtn = document.getElementById("notificationBtn");
    const notificationDropdown = document.getElementById(
        "notificationDropdown",
    );

    if (notificationBtn && notificationDropdown) {
        notificationBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            closeProfileDropdown();

            if (notificationDropdown.classList.contains("show")) {
                notificationDropdown.classList.remove("show");
            } else {
                notificationDropdown.classList.add("show");
            }
        });
    }

    // User Profile Dropdown
    const userProfileBtn = document.getElementById("userProfileBtn");
    const profileDropdown = document.getElementById("profileDropdown");

    function closeProfileDropdown() {
        if (profileDropdown && profileDropdown.classList.contains("show")) {
            profileDropdown.classList.remove("show");
        }
    }

    if (userProfileBtn && profileDropdown) {
        userProfileBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            closeNotificationDropdown();

            if (profileDropdown.classList.contains("show")) {
                profileDropdown.classList.remove("show");
            } else {
                profileDropdown.classList.add("show");
            }
        });
    }

    // Close dropdowns when clicking outside
    document.addEventListener("click", function () {
        closeNotificationDropdown();
        closeProfileDropdown();
    });

    function closeNotificationDropdown() {
        if (
            notificationDropdown &&
            notificationDropdown.classList.contains("show")
        ) {
            notificationDropdown.classList.remove("show");
        }
    }

    // Loading Overlay
    const loadingOverlay = document.getElementById("loadingOverlay");

    function showLoading() {
        if (loadingOverlay) {
            loadingOverlay.classList.add("show");
        }
    }

    function hideLoading() {
        if (loadingOverlay) {
            loadingOverlay.classList.remove("show");
        }
    }

    // Show loading on form submissions and link clicks
    const forms = document.querySelectorAll("form");
    forms.forEach((form) => {
        form.addEventListener("submit", function () {
            showLoading();
        });
    });

    const links = document.querySelectorAll("a[href]");
    links.forEach((link) => {
        link.addEventListener("click", function (e) {
            // Skip external links, anchor links, and links with data-no-loading attribute
            if (
                this.hostname !== window.location.hostname ||
                this.hash !== "" ||
                this.getAttribute("target") === "_blank" ||
                this.getAttribute("data-no-loading") === "true"
            ) {
                return;
            }

            showLoading();
        });
    });

    // Hide loading when page is fully loaded
    window.addEventListener("load", function () {
        hideLoading();
    });

    // Auto-dismiss alerts after 5 seconds
    setTimeout(function () {
        const alerts = document.querySelectorAll(".alert");
        alerts.forEach(function (alert) {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(function () {
                alert.remove();
            }, 500);
        });
    }, 5000);

    // Add smooth scroll behavior
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute("href"));
            if (target) {
                target.scrollIntoView({
                    behavior: "smooth",
                    block: "start",
                });
            }
        });
    });

    // Add interactive table row selection
    const tableRows = document.querySelectorAll("tbody tr");
    tableRows.forEach((row) => {
        row.addEventListener("click", function (e) {
            // Skip if clicking on a link or button
            if (e.target.tagName === "A" || e.target.tagName === "BUTTON") {
                return;
            }

            // Toggle selection class
            this.classList.toggle("selected");
        });
    });

    // Add keyboard shortcuts
    document.addEventListener("keydown", function (e) {
        // Press 'Ctrl+/' to toggle sidebar on desktop
        if (e.ctrlKey && e.key === "/") {
            e.preventDefault();
            if (window.innerWidth > 768) {
                sidebar.classList.toggle("collapsed");
            } else {
                openSidebar();
            }
        }

        // Press 'Escape' to close sidebar on mobile or modals
        if (e.key === "Escape") {
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
            hideShortcutsModal();
            closeProfileDropdown();
            closeNotificationDropdown();
        }

        // Press 'Ctrl+K' to focus search
        if (e.ctrlKey && e.key === "k") {
            e.preventDefault();
            if (globalSearch) {
                globalSearch.focus();
            }
        }

        // Press 'G' followed by 'D' to go to Dashboard
        if (e.key === "g") {
            document.addEventListener("keydown", function gHandler(e) {
                if (e.key === "d") {
                    e.preventDefault();
                    window.location.href = "/";
                }
                document.removeEventListener("keydown", gHandler);
            });
        }

        // Press 'G' followed by 'B' to go to Items
        if (e.key === "g") {
            document.addEventListener("keydown", function gHandler(e) {
                if (e.key === "b") {
                    e.preventDefault();
                    window.location.href = "/items";
                }
                document.removeEventListener("keydown", gHandler);
            });
        }

        // Press 'G' followed by 'P' to go to Borrowings
        if (e.key === "g") {
            document.addEventListener("keydown", function gHandler(e) {
                if (e.key === "p") {
                    e.preventDefault();
                    window.location.href = "/borrowings";
                }
                document.removeEventListener("keydown", gHandler);
            });
        }
    });

    // Add responsive table functionality
    const tables = document.querySelectorAll(".table-container table");
    tables.forEach((table) => {
        const headers = Array.from(table.querySelectorAll("thead th")).map(
            (th) => th.textContent,
        );

        table.querySelectorAll("tbody tr").forEach((row) => {
            row.querySelectorAll("td").forEach((cell, index) => {
                if (window.innerWidth <= 768 && headers[index]) {
                    cell.setAttribute("data-label", headers[index]);
                }
            });
        });
    });

    // Add interactive button ripple effect
    const buttons = document.querySelectorAll(".btn");
    buttons.forEach((button) => {
        button.addEventListener("click", function (e) {
            const ripple = document.createElement("span");
            ripple.classList.add("ripple");

            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.width = ripple.style.height = size + "px";
            ripple.style.left = x + "px";
            ripple.style.top = y + "px";

            this.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });

    // Performance optimization: Lazy load images
    const images = document.querySelectorAll("img[data-src]");
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute("data-src");
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach((img) => {
        imageObserver.observe(img);
    });

    // Add tooltips
    const tooltipElements = document.querySelectorAll("[title]");
    tooltipElements.forEach((element) => {
        const title = element.getAttribute("title");
        element.removeAttribute("title");

        const tooltip = document.createElement("div");
        tooltip.className = "tooltip";
        tooltip.textContent = title;
        document.body.appendChild(tooltip);

        element.addEventListener("mouseenter", function (e) {
            const rect = this.getBoundingClientRect();
            tooltip.style.left =
                rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + "px";
            tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + "px";
            tooltip.classList.add("show");
        });

        element.addEventListener("mouseleave", function () {
            tooltip.classList.remove("show");
        });
    });

    // Add real-time search highlighting
    function highlightSearchTerms(searchTerm) {
        if (searchTerm.length < 3) return;

        const elementsToSearch = document.querySelectorAll(
            "table td, .card h3, .card p",
        );
        const regex = new RegExp(`(${searchTerm})`, "gi");

        elementsToSearch.forEach((element) => {
            const text = element.textContent;
            if (text.toLowerCase().includes(searchTerm.toLowerCase())) {
                // Store original text if not already stored
                if (!element.dataset.originalText) {
                    element.dataset.originalText = text;
                }

                // Highlight search term
                element.innerHTML = element.dataset.originalText.replace(
                    regex,
                    '<mark class="search-highlight">$1</mark>',
                );
            } else if (element.dataset.originalText) {
                // Restore original text if search term doesn't match
                element.textContent = element.dataset.originalText;
            }
        });
    }

    // Listen for search input changes
    if (globalSearch) {
        globalSearch.addEventListener("input", function (e) {
            highlightSearchTerms(e.target.value);
        });
    }
});
