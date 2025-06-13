const sidebarData = {
    dashboard: [{
        path: "admin-dashboard",
        name: "Dashboard",
        icon: "fa-sliders"
    }],
    management: [{
        path: "user-management",
        name: "User Management",
        icon: "fa-users"
    },
    {
        path: "product-management",
        name: "Product Management",
        icon: "fa-bag-shopping"
    },
    {
        path: "categories",
        name: "Categories & Brands",
        icon: "fa-layer-group"
    },
    {
        path: "order-management",
        name: "Order Management",
        icon: "fa-file-lines"
    },
    ],
    analytics: [{
        path: "revenue",
        name: "Revenue",
        icon: "fa-chart-line"
    },],
    // system: [{
    //     path: "settings",
    //     name: "Settings",
    //     icon: "fa-gears"
    // },]
}

function createSidebarElements() {
    const path = window.location.pathname.split("/").pop(); // Lấy đường dẫn hiện tại
    const currentPage = path.split(".")[0]; // Lấy tên file hiện tại (không có phần mở rộng)

    // Lấy phần tử sidebar
    const sidebar = document.querySelector(".admin-sidebar__section-container"); // Lấy phần tử sidebar

    if (sidebar.innerHTML.trim() === "") {
        // Tạo các phần tử sidebar cho từng mục trong sidebarData
        for (const section in sidebarData) {
            const sidebarSection = document.createElement("div");
            sidebarSection.classList.add("admin-sidebar__section");
            sidebarSection.innerHTML = `
                <div class="text-lg font-bold text-white admin-sidebar__section-header"></div>
                <div class="admin-sidebar__list-container text-sm">
                    <ul class="flex-column admin-sidebar__list nav nav-pills"></ul>
                </div>
            `;

            sidebar.appendChild(sidebarSection);
            const sidebarList = sidebarSection.querySelector(".admin-sidebar__list");
            const sidebarSectionHeader = sidebarSection.querySelector(".admin-sidebar__section-header");

            const sectionHeader = document.createElement("div");
            sectionHeader.classList.add("admin-sidebar__section-header", "text-lg", "font-bold", "text-white");
            sectionHeader.innerText = section.charAt(0).toUpperCase() + section.slice(1);
            sidebarList.appendChild(sectionHeader);

            sidebarData[section].forEach(item => {
                const listItem = document.createElement("li");
                listItem.classList.add("admin-sidebar__item");

                const link = document.createElement("a");
                link.classList.add("d-flex", "nav-link", "gap-3", "text-base");
                link.classList.toggle("active", currentPage === item.path); // Thêm class active nếu trang hiện tại trùng với đường dẫn
                link.setAttribute("role", "button");
                link.setAttribute("href", `./${item.path}.php`);
                link.innerHTML = `
                    <span style="width: 1rem" class="d-flex align-items-center justify-content-center">
                        <i class="fas ${item.icon}"></i>
                    </span>
                    ${item.name}
                `;

                listItem.appendChild(link);
                sidebarList.appendChild(listItem);
            });
        }
    }
}

function createPagination(data) {
    function getUrlParam(name) {
        const url = new URL(window.location.href);
        return url.searchParams.get(name);
    }

    function setUrlParam(name, value) {
        const url = new URL(window.location.href);
        url.searchParams.set(name, value);
        return url.pathname + '?' + url.searchParams.toString();
    }

    function renderPagination(totalPages, currentPage) {
        let html = '';
        // Previous button
        html += `<li class="page-item${currentPage <= 1 ? ' disabled' : ''}">
                <a class="page-link" href="${currentPage > 1 ? setUrlParam('page', currentPage - 1) : '#'}">Previous</a>
            </li>`;
        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            html += `<li class="page-item page-number${i === currentPage ? ' active' : ''}">
                    <a class="page-link" href="${setUrlParam('page', i)}"${i === currentPage ? ' aria-current="page"' : ''}>${i}</a>
                </li>`;
        }
        // Next button
        html += `<li class="page-item${currentPage >= totalPages ? ' disabled' : ''}">
                <a class="page-link" href="${currentPage < totalPages ? setUrlParam('page', currentPage + 1) : '#'}">Next</a>
            </li>`;
        $(data.containerId).html(html);
    }

    // Get totalPages and currentPage from PHP
    const totalPages = data.totalPages;
    const currentPage = data.currentPage;
    renderPagination(totalPages, currentPage);

    // Handle limit change
    $('#records_limit').on('change', function () {
        const url = new URL(window.location.href);
        url.searchParams.set('limit', $(this).val());
        url.searchParams.set('page', 1);
        window.location.href = url.pathname + '?' + url.searchParams.toString();
    });

    // Set limit select to current value
    $('#records_limit').val(data.limit);
}

function checkLeapYear(year) {
    return !(year & 3 || year & 15 && !(year % 25));
    // return (year % 4 === 0 && year % 100 !== 0) || (year % 400 === 0);
}

function sortBy(column) {
    const currentUrl = new URL(window.location.href);
    const currentSortBy = currentUrl.searchParams.get("sortBy") || "id";
    const currentSortOrder = currentUrl.searchParams.get("sortOrder") || "";

    let newSortOrder = "";
    if (currentSortBy === column) {
        if (currentSortOrder === "asc") {
            newSortOrder = "desc";
        } else if (currentSortOrder === "desc") {
            newSortOrder = "";
        } else {
            newSortOrder = "asc";
        }
    } else {
        newSortOrder = ""; // Default to neutral if sorting by a different column
    }

    currentUrl.searchParams.set("sortBy", column);
    currentUrl.searchParams.set("sortOrder", newSortOrder !== "" ? newSortOrder : "neu");
    window.location.href = currentUrl.toString();
}