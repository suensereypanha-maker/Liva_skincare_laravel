

/* =========================
   SIDEBAR TOGGLE
========================= */

const sidebar = document.getElementById("sidebar");
const main = document.getElementById("main");
const overlay = document.getElementById("overlay");
const menuToggle = document.getElementById("menuToggle");
const content = document.getElementById("content");

menuToggle.addEventListener("click", toggleSidebar);
overlay.addEventListener("click", toggleSidebar);
window.addEventListener("resize", syncClosedTooltips);

function syncClosedTooltips() {
    const isClosed = sidebar.classList.contains("closed") && window.innerWidth > 768;

    document.querySelectorAll(".menu-link, .menu-toggle-sub").forEach(item => {
        const label = item.querySelector("span");
        if (!label) return;

        if (isClosed) {
            item.setAttribute("title", label.textContent.trim());
        } else {
            item.removeAttribute("title");
        }
    });
}

function toggleSidebar() {

    if (window.innerWidth <= 768) {

        sidebar.classList.toggle("show");
        overlay.classList.toggle("show");

    } else {

        sidebar.classList.toggle("closed");
        main.classList.toggle("full");
        syncClosedTooltips();

    }
}


/* =========================
   SLIDE SUBMENU
========================= */

document.querySelectorAll(".menu-toggle-sub").forEach(menu => {

    menu.addEventListener("click", function (event) {

        event.preventDefault();

        const group = this.parentElement;

        if (window.innerWidth > 768 && sidebar.classList.contains("closed")) {
            sidebar.classList.remove("closed");
            main.classList.remove("full");
            group.classList.add("open");
            syncClosedTooltips();
            return;
        }

        group.classList.toggle("open");

    });

});


/* =========================
   PAGE CONTENT
========================= */

const pages = {

    dashboard: `
        <h3 class="mb-4">Dashboard</h3>

        <div class="row g-4">

            <div class="col-md-6 col-xl-3">
                <div class="dashboard-card">
                    <div class="card-icon blue">
                        <i class="bi bi-people"></i>
                    </div>
                    <p>Total Users</p>
                    <h2>1,250</h2>
                    <span class="text-success">+12% this month</span>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="dashboard-card">
                    <div class="card-icon green">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <p>Total Products</p>
                    <h2>350</h2>
                    <span class="text-success">+8% this month</span>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="dashboard-card">
                    <div class="card-icon orange">
                        <i class="bi bi-cart3"></i>
                    </div>
                    <p>Total Orders</p>
                    <h2>520</h2>
                    <span class="text-success">+15% this month</span>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="dashboard-card">
                    <div class="card-icon purple">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <p>Total Revenue</p>
                    <h2>$8,500</h2>
                    <span class="text-success">+20% this month</span>
                </div>
            </div>

        </div>

        <div class="dashboard-card chart-card mt-4">
            <div class="chart-container">
                <canvas id="myChart"></canvas>
            </div>
        </div>

        <div class="dashboard-card welcome-card mt-4">
            <h5>Welcome to Native Admin</h5>
            <p>Dashboard overview and statistics.</p>
            <button class="btn btn-primary">Get Started</button>
        </div>
    `,

    "all-users": createPage("All Users"),
    "add-user": createPage("Add User"),
    "user-roles": createPage("User Roles"),

    "all-products": createPage("All Products"),
    "add-product": createPage("Add Product"),
    "categories": createPage("Categories"),

    "all-orders": createPage("All Orders"),
    "pending-orders": createPage("Pending Orders"),
    "completed-orders": createPage("Completed Orders"),

    reports: createPage("Reports"),

    "general-settings": createPage("General Settings"),
    security: createPage("Security"),

    profile: createPage("Profile")
};


/* Create simple page */
function createPage(title) {

    return `
        <h3 class="mb-4">${title}</h3>

        <div class="dashboard-card">
            <h5>${title}</h5>
            <p class="text-secondary">
                This is the ${title} page content.
            </p>
        </div>
    `;

}

/* Build breadcrumb HTML for a page from the sidebar menu structure */
function createBreadcrumb(page) {

    const items = [{ label: "Home", page: "dashboard" }];
    const activeLink = document.querySelector(`.menu [data-page="${page}"]`);

    if (page === "dashboard") {
        items.push({ label: "Dashboard", active: true });
    } else if (activeLink) {
        const group = activeLink.closest(".menu-group");

        if (group) {
            const groupLabel = group.querySelector(".menu-toggle-sub span")?.textContent.trim();
            const firstSubPage = group.querySelector(".submenu [data-page]")?.dataset.page;

            if (groupLabel) {
                items.push({ label: groupLabel, page: firstSubPage });
            }
        }

        const label = activeLink.querySelector("span")?.textContent.trim() || activeLink.textContent.trim();
        items.push({ label, active: true });
    } else {
        items.push({ label: "Page Not Found", active: true });
    }

    const listHtml = items.map(item => {
        if (item.active) {
            return `
                <li class="breadcrumb-item" aria-current="page">
                    <a class="breadcrumb-link active" href="#">${item.label}</a>
                </li>
            `;
        }

        return `
            <li class="breadcrumb-item">
                <a class="breadcrumb-link" href="#" data-page="${item.page}">${item.label}</a>
            </li>
        `;
    }).join('<li class="breadcrumb-divider">/</li>');

    return `
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">${listHtml}</ol>
        </nav>
    `;

}

function navigateTo(page) {

    const targetLink = document.querySelector(`.menu [data-page="${page}"]`);

    // Remove active state
    document.querySelectorAll(".menu [data-page]").forEach(item => {
        item.classList.remove("active");
    });

    if (targetLink) {
        targetLink.classList.add("active");

        const group = targetLink.closest(".menu-group");
        if (group) {
            group.classList.add("open");
        }
    }

    // Load breadcrumb + page content
    const label = targetLink?.querySelector("span")?.textContent.trim() || targetLink?.textContent.trim();
    const pageHtml = pages[page] || (label ? createPage(label) : createPage("Page Not Found"));
    content.innerHTML = createBreadcrumb(page) + pageHtml;
    renderChart();

    // Close mobile sidebar
    if (window.innerWidth <= 768) {
        sidebar.classList.remove("show");
        overlay.classList.remove("show");
    }

}


/* =========================
   MENU NAVIGATION
========================= */

document.querySelectorAll(".menu [data-page]").forEach(link => {

    link.addEventListener("click", function (event) {

        event.preventDefault();
        navigateTo(this.dataset.page);

    });

});

content.addEventListener("click", function (event) {

    const breadcrumbLink = event.target.closest(".breadcrumb-link");
    if (!breadcrumbLink) return;

    event.preventDefault();

    const page = breadcrumbLink.dataset.page;
    if (page) {
        navigateTo(page);
    }

});

const logoutBtn = document.getElementById("logoutBtn");
if (logoutBtn) {
    logoutBtn.addEventListener("click", function (event) {
        event.preventDefault();
        if (confirm("Are you sure you want to logout?")) {
            const logoutForm = document.getElementById("adminLogoutForm");
            if (logoutForm) {
                logoutForm.submit();
            } else {
                window.location.href = this.getAttribute("href") || "/admin/login";
            }
        }
    });
}


/* =========================
   LANGUAGE SWITCHER
========================= */

const langDropdown = document.getElementById("langDropdown");
const langBtn = document.getElementById("langBtn");
const langFlag = document.getElementById("langFlag");
const langLabel = document.getElementById("langLabel");
const langOptions = document.querySelectorAll(".lang-option");

function setLanguage(lang) {

    const selected = document.querySelector(`.lang-option[data-lang="${lang}"]`);
    if (!selected) return;

    langOptions.forEach(option => option.classList.remove("active"));
    selected.classList.add("active");

    langFlag.textContent = selected.dataset.flag;
    langLabel.textContent = selected.dataset.label;
    document.documentElement.lang = lang;
    localStorage.setItem("admin_lang", lang);

}

if (langDropdown && langBtn) {

    const savedLang = localStorage.getItem("admin_lang") || "en";
    setLanguage(savedLang);

    langBtn.addEventListener("click", function (event) {
        event.stopPropagation();
        const isOpen = langDropdown.classList.toggle("open");
        langBtn.setAttribute("aria-expanded", String(isOpen));
    });

    langOptions.forEach(option => {
        option.addEventListener("click", function () {
            setLanguage(this.dataset.lang);
            langDropdown.classList.remove("open");
            langBtn.setAttribute("aria-expanded", "false");
        });
    });

    document.addEventListener("click", function (event) {
        if (!langDropdown.contains(event.target)) {
            langDropdown.classList.remove("open");
            langBtn.setAttribute("aria-expanded", "false");
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            langDropdown.classList.remove("open");
            langBtn.setAttribute("aria-expanded", "false");
        }
    });

}
/* =========================
   DASHBOARD CHART
========================= */

let myChartInstance = null;

function renderChart() {

    const canvas = document.getElementById("myChart");
    if (!canvas || typeof Chart === "undefined") return;

    if (myChartInstance) {
        myChartInstance.destroy();
    }

    const xValues = [100, 200, 300, 400, 500, 600, 700, 800, 900, 1000];

    myChartInstance = new Chart(canvas, {
        type: "line",
        data: {
            labels: xValues,
            datasets: [
                {
                    label: "Skincare",
                    data: [860, 1140, 1060, 1060, 1070, 1110, 1330, 2210, 7830, 2478],
                    borderColor: "#1f3e2b",
                    fill: false
                },
                {
                    label: "Hair Care",
                    data: [1600, 1700, 1700, 1900, 2000, 2700, 4000, 5000, 6000, 7000],
                    borderColor: "#9b7d49",
                    fill: false
                },
                {
                    label: "Body Care",
                    data: [300, 700, 2000, 5000, 6000, 4000, 2000, 1000, 200, 100],
                    borderColor: "#985b48",
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });

}

renderChart();