// =============================================
// DASHBOARD NAVIGATION & UI FUNCTIONS
// =============================================

let dash_icon = document.getElementById("dash-icon");
let dashIconClose = document.getElementById("dash-icon-close");
let sidebarDash = document.querySelector(".sidebar-dash");
let sideBarItems = document.querySelectorAll(".side-bar-items li");

// Mobile sidebar toggle
if (dash_icon && dashIconClose && sidebarDash) {
    dash_icon.addEventListener("click", function () {
        sidebarDash.classList.add("active");
        dashIconClose.style.display = "block";
        dash_icon.style.display = "none";
    });

    dashIconClose.addEventListener("click", function () {
        sidebarDash.classList.remove("active");
        dashIconClose.style.display = "none";
        dash_icon.style.display = "block";
    });
}

// Sidebar item click handlers
if (sideBarItems.length > 0) {
    sideBarItems.forEach((li) => {
        li.addEventListener("click", () => {
            sideBarItems.forEach((i) => i.classList.remove("activeLi"));
            li.classList.add("activeLi");
            if (window.innerWidth <= 626) {
                if (sidebarDash) sidebarDash.classList.remove("active");
                if (dash_icon) dash_icon.style.display = "block";
                if (dashIconClose) dashIconClose.style.display = "none";
            }
        });
    });
}

// =============================================
// UTILITY FUNCTIONS
// =============================================

// Debounce function for search
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Notification function
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existing = document.querySelectorAll('.notification');
    existing.forEach(el => el.remove());

    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 5px;
        color: white;
        font-weight: bold;
        z-index: 10000;
        transition: opacity 0.3s;
        background-color: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#17a2b8'};
    `;
    document.body.appendChild(notification);

    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// =============================================
// CALCULATION FUNCTIONS (WITH ERROR HANDLING)
// =============================================

function updateMonthlyTotal() {
    try {
        let total = 0;
        const totalCells = document.querySelectorAll("#incomeTable tbody .total-price");
        totalCells.forEach((cell) => {
            total += Number(cell.textContent) || 0;
        });
        const monthlyTotalElement = document.getElementById("monthlyTotal");
        if (monthlyTotalElement) {
            monthlyTotalElement.textContent = total;
        }
    } catch (error) {
        console.log("updateMonthlyTotal skipped - elements not found");
    }
}

function updateIncomeTotal() {
    try {
        let totalIn = 0;
        const incomeCells = document.querySelectorAll("#incomeSummaryTable tbody .totalpriceOfincome");
        incomeCells.forEach((cell) => {
            totalIn += Number(cell.textContent) || 0;
        });
        const totalIncomeElement = document.getElementById("totalIncome");
        if (totalIncomeElement) {
            totalIncomeElement.textContent = totalIn;
        }
    } catch (error) {
        console.log("updateIncomeTotal skipped - elements not found");
    }
}

function updateCostTotal() {
    try {
        let totalCo = 0;
        const costCells = document.querySelectorAll("#costTabeleSummary tbody .totalCostOfType");
        costCells.forEach((cell) => {
            totalCo += Number(cell.textContent) || 0;
        });
        const totalCostElement = document.getElementById("totalCost");
        if (totalCostElement) {
            totalCostElement.textContent = totalCo;
        }
    } catch (error) {
        console.log("updateCostTotal skipped - elements not found");
    }
}

function updateProfits() {
    try {
        let totalProfit = 0;
        const profitRows = document.querySelectorAll("#profitTable tbody tr");
        
        profitRows.forEach((row) => {
            const income = Number(row.querySelector(".income")?.textContent) || 0;
            const cost = Number(row.querySelector(".cost")?.textContent) || 0;
            const profitCell = row.querySelector(".profit");

            if (profitCell) {
                let profit = income - cost;
                profitCell.textContent = profit;
                totalProfit += profit;
            }
        });

        const totalProfitElement = document.getElementById("totalProfit");
        if (totalProfitElement) {
            totalProfitElement.textContent = totalProfit;
        }
    } catch (error) {
        console.log("updateProfits skipped - elements not found");
    }
}

// =============================================
// DASHBOARD SECTION MANAGEMENT
// =============================================

// Product List Structure
let listNameProduct = [
    "View Product List",
    "Available Products List",
    "Sold Product",
    "Ordered products",
    "Stock Alert",
    "Discount Products",
    "Return Products",
];

let adminDashboardProductList = document.querySelector(".admin-dashboard-product-list");
let listOfProduct = document.getElementById("listOfProduct");
let productListItems = document.querySelectorAll(".productList");

// Tables Structure Display
const sections = [
    { liClass: "todaySummary", divId: "todaySummary" },
    { liClass: "monthlySummary", divId: "monthlySummary" },
    { liClass: "returnSummary", divId: "returnSummary" },
    { liClass: "orderedSummary", divId: "orderedSummary" },
    { liClass: "alertSummary", divId: "alertSummary" },
    { liClass: "incomeSummary", divId: "incomeSummary" },
    { liClass: "costSummary", divId: "costSummary" },
    { liClass: "profitSummary", divId: "profitSummary" },
    { liClass: "userDetails", divId: "userDetails" },
    { liClass: "userFeedback", divId: "userFeedback" },
    { liClass: "userEnquery", divId: "userEnquery" },
    { liClass: "userSuscription", divId: "userSuscription" },
    { liClass: "availablesummary", divId: "availablesummary" },
    { liClass: "soldSummary", divId: "soldSummary" },
    { liClass: "discountSummary", divId: "discountSummary" },
];

// Barchart Data
const productData = {
    total: 600,
    sold: 450,
    available: 300,
    returned: 30,
};

let barchartDiv = document.querySelector(".barchart-div");
let growth = document.getElementById("growth");

// Function to hide all sections
function hideAllSections() {
    console.log('🔄 Hiding all sections...');
    
    // Hide main sections
    sections.forEach((s) => {
        const div = document.getElementById(s.divId);
        if (div) {
            console.log(`Hiding section: ${s.divId}`);
            div.style.display = "none";
        }
    });

    // Hide product list
    if (adminDashboardProductList) {
        console.log('Hiding product list');
        adminDashboardProductList.style.display = "none";
    } else {
        console.log('Product list element not found');
    }

    // Hide barchart
    if (barchartDiv) {
        barchartDiv.style.display = "none";
    }

    // Hide partners section
    let partnersSection = document.querySelector(".partners-section");
    if (partnersSection) {
        partnersSection.style.display = "none";
    }

    // Remove active box classes
    if (growth) growth.classList.remove("activeBox");
    let partener = document.getElementById("partener");
    if (partener) partener.classList.remove("activeBox");
    
    console.log('✅ All sections hidden');
}

// Set default section (Today's Summary)
function setDefaultSection() {
    hideAllSections();
    const defaultSection = document.getElementById("todaySummary");
    const defaultLi = document.querySelector(".todaySummary");
    if (defaultSection) defaultSection.style.display = "block";
    if (defaultLi) defaultLi.classList.add("activeLi");
}

// Create barchart function
function createBarchart() {
    const chart = document.getElementById("chart");
    if (!chart) return;

    // Clear existing chart content
    chart.innerHTML = '';
    
    const maxHeight = 300;

    for (const key in productData) {
        const value = productData[key];

        const wrapper = document.createElement("div");
        wrapper.classList.add("bar-wrapper");

        const bar = document.createElement("div");
        bar.classList.add("bar");

        const label = document.createElement("div");
        label.classList.add("bar-label");
        label.textContent = key.charAt(0).toUpperCase() + key.slice(1);

        wrapper.appendChild(bar);
        wrapper.appendChild(label);
        chart.appendChild(wrapper);
        
        setTimeout(() => {
            bar.style.height =
                (value / Math.max(...Object.values(productData))) * maxHeight + "px";
            bar.textContent = value;
        }, 100);
    }
}

// Initialize dashboard sections
function initDashboardSections() {
    console.log("📊 Initializing dashboard sections...");
    
    // Hide all sections initially
    sections.forEach((s) => {
        const div = document.getElementById(s.divId);
        if (div) div.style.display = "none";
        const li = document.querySelector(`.${s.liClass}`);
        if (li) li.classList.remove("activeLi");
    });

    // Set default section
    setDefaultSection();

    // Product list click handlers
    if (productListItems.length > 0) {
        productListItems.forEach((cpl) => {
            cpl.addEventListener("click", function () {
                console.log('📦 Product list clicked');
                hideAllSections();
                
                if (adminDashboardProductList) {
                    adminDashboardProductList.style.display = "block";
                    console.log('✅ Product list displayed');
                }

                productListItems.forEach((p) => p.classList.remove("activeLi"));
                cpl.classList.add("activeLi");

                let clickedText = cpl.innerText.trim();
                if (listNameProduct.includes(clickedText) && listOfProduct) {
                    listOfProduct.innerText = clickedText;
                }
            });
        });
    }

    // Section click handlers - ENHANCED WITH DEBUGGING
    sections.forEach((section) => {
        const li = document.querySelector(`.${section.liClass}`);
        const div = document.getElementById(section.divId);
        
        if (!li || !div) {
            console.log(`❌ Section not found: ${section.liClass} -> ${section.divId}`);
            return;
        }

        li.addEventListener("click", () => {
            console.log(`🎯 ${section.liClass} clicked, showing ${section.divId}`);
            
            hideAllSections();
            div.style.display = "block";
            li.classList.add("activeLi");

            // SPECIAL HANDLING FOR USER DETAILS
            if (section.liClass === "userDetails") {
                console.log('👥 User Details section activated');
                // Make sure product list is hidden
                if (adminDashboardProductList) {
                    adminDashboardProductList.style.display = "none";
                }
                // Load user data
                loadUserTable(1, "");
            }

            // SPECIAL HANDLING FOR USER FEEDBACK
            if (section.liClass === "userFeedback") {
                console.log('💬 User Feedback section activated');
                if (adminDashboardProductList) {
                    adminDashboardProductList.style.display = "none";
                }
                // Load feedback data
                loadFeedbackTable(1, "");
            }

            // SPECIAL HANDLING FOR USER ENQUIRY
            if (section.liClass === "userEnquery") {
                console.log('📧 User Enquiry section activated');
                if (adminDashboardProductList) {
                    adminDashboardProductList.style.display = "none";
                }
                // Load enquiry data
                loadEnquiryTable(1, "");
            }

            // SPECIAL HANDLING FOR USER SUBSCRIPTION
            if (section.liClass === "userSuscription") {
                console.log('📧 User Subscription section activated');
                if (adminDashboardProductList) {
                    adminDashboardProductList.style.display = "none";
                }
                // Load subscription data
                loadSubscriptionTable(1, "");
            }

            // Remove active from product list items
            if (productListItems.length > 0) {
                productListItems.forEach((p) => p.classList.remove("activeLi"));
            }
        });
    });

    // Barchart click handler
    if (growth && barchartDiv) {
        growth.addEventListener("click", function () {
            hideAllSections();
            barchartDiv.style.display = "block";
            growth.classList.add("activeBox");

            // Create barchart when growth box is clicked
            createBarchart();

            // Remove active from sidebar items
            if (sideBarItems.length > 0) {
                sideBarItems.forEach((item) => item.classList.remove("activeLi"));
            }
            if (productListItems.length > 0) {
                productListItems.forEach((p) => p.classList.remove("activeLi"));
            }
        });
    }
}

// =============================================
// NAVIGATION FUNCTIONS
// =============================================

// Staff List Page
function initStaffPage() {
    let staffPage = document.getElementById("staffPage");
    if (staffPage) {
        staffPage.addEventListener("click", function () {
            window.location.href = "staffList.php";
        });
    }
}

// Promotion Page Active
function initPromotionLink() {
    let promotionLink = document.querySelector(".promotionLink");
    if (promotionLink) {
        promotionLink.addEventListener("click", function () {
            window.location.href = "promationAds.php";
        });
    }
}

// Add new Form display
function initNewProduct() {
    let newProduct = document.querySelector(".new-product");
    if (newProduct) {
        newProduct.addEventListener("click", function () {
            window.location.href = "addProduct.php";
        });
    }
}

// Product Details Code Display
function initProductDetailsLinks() {
    let dashProductCode = document.querySelectorAll(".dash-product-code");
    dashProductCode.forEach((cdc) => {
        cdc.addEventListener("click", function () {
            window.location.href = "DashProductDetails.php";
        });
    });

    let underSpecefic = document.querySelectorAll(".underSpecefic");
    underSpecefic.forEach((cus) => {
        cus.addEventListener("click", function () {
            window.location.href = "DashProductDetails.php";
        });
    });
}

// Partner List
function partnerDisplay() {
    let partnersSection = document.querySelector(".partners-section");
    let partener = document.getElementById("partener");
    if (partener && partnersSection) {
        partener.addEventListener("click", function () {
            hideAllSections();
            partnersSection.style.display = "block";
            partener.classList.add("activeBox");

            // Remove active from sidebar items
            if (sideBarItems.length > 0) {
                sideBarItems.forEach((item) => item.classList.remove("activeLi"));
            }
            if (productListItems.length > 0) {
                productListItems.forEach((p) => p.classList.remove("activeLi"));
            }
        });
    }
}

// Home Location
function homeLocation() {
    let biHouseDoorFill = document.querySelectorAll(".bi-house-door-fill");
    biHouseDoorFill.forEach((cbhdf) => {
        cbhdf.addEventListener("click", function () {
            window.location.href = "../index.php";
        });
    });
}

// Admin Location
function adminLocation() {
    let faUserTie = document.querySelectorAll(".fa-user-tie");
    faUserTie.forEach((cfut) => {
        cfut.addEventListener("click", function () {
            window.location.href = "dashboard.php";
        });
    });
}

// =============================================
// USER DETAILS FUNCTIONALITY
// =============================================

// User Details Function
function loadUserTable(page = 1, search = "") {
    console.log("👥 Loading user data...", { page, search });
    
    const userContainer = document.getElementById("userDetails");
    if (!userContainer) {
        console.log("❌ User container not found");
        return;
    }

    const params = new URLSearchParams({ 
        user_table: 1,
        page: page,
        ajax: '1'
    });
    
    if (search) {
        params.append("search", search);
    }

    fetch(`${window.location.pathname}?${params.toString()}`, {
        headers: { "X-Requested-With": "XMLHttpRequest" }
    })
    .then(res => {
        if (!res.ok) throw new Error('Network response was not ok');
        return res.text();
    })
    .then(html => {
        console.log("✅ User data loaded successfully");
        userContainer.innerHTML = html;
        
        // Setup event listeners for the newly loaded content
        setupUserDetailsEvents();
    })
    .catch(err => {
        console.error('❌ Error loading users:', err);
        userContainer.innerHTML = `
            <div class="summary-list-items">
                <h2 style="text-align:center; margin:20px 0; color:red;">Error Loading Customer Details</h2>
                <div class="summary-item">
                    <p style="text-align:center; color:red;">Failed to load user data: ${err.message}</p>
                </div>
            </div>
        `;
    });
}

function setupUserDetailsEvents() {
    const userContainer = document.getElementById("userDetails");
    if (!userContainer) return;

    // Search input handler
    const userSearchInput = document.getElementById("userSearchInput");
    if (userSearchInput) {
        // Remove any existing event listeners
        const newInput = userSearchInput.cloneNode(true);
        userSearchInput.parentNode.replaceChild(newInput, userSearchInput);
        
        newInput.addEventListener("input", debounce(function(e) {
            console.log("🔍 User search:", e.target.value);
            loadUserTable(1, e.target.value);
        }, 500));
    }

    // Search button handler
    const userSearchBtn = document.getElementById("userSearchBtn");
    if (userSearchBtn) {
        userSearchBtn.addEventListener("click", function() {
            const searchInput = document.getElementById("userSearchInput");
            loadUserTable(1, searchInput?.value || "");
        });
    }

    // Pagination handler
    userContainer.addEventListener("click", function(e) {
        const paginationLink = e.target.closest(".pagination a");
        if (paginationLink) {
            e.preventDefault();
            e.stopPropagation();
            const page = parseInt(paginationLink.getAttribute('data-page')) || 1;
            const search = paginationLink.getAttribute('data-search') || "";
            console.log("📄 User pagination:", page, search);
            loadUserTable(page, search);
        }

        // Remove user button
        const removeBtn = e.target.closest(".remove-user-btn");
        if (removeBtn) {
            e.preventDefault();
            e.stopPropagation();
            const userId = removeBtn.getAttribute("data-user-id");
            if (confirm("Are you sure you want to remove this user?")) {
                removeUser(userId, removeBtn);
            }
        }
    });
}

function removeUser(userId, button) {
    if (!userId) return;

    button.disabled = true;
    button.textContent = "Removing...";
    button.style.opacity = "0.6";

    fetch("", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "action=remove_user&user_id=" + userId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, "success");
            const row = button.closest("tr");
            if (row) {
                row.style.backgroundColor = "#f8d7da";
                setTimeout(() => {
                    row.remove();
                    // Reload the current page to refresh data
                    const currentSearch = document.getElementById("userSearchInput")?.value || "";
                    loadUserTable(1, currentSearch);
                }, 1000);
            }
        } else {
            showNotification("Error: " + data.message, "error");
            resetButton(button, "Remove");
        }
    })
    .catch(err => {
        showNotification("Error: " + err.message, "error");
        resetButton(button, "Remove");
    });
}

function resetButton(button, text) {
    button.disabled = false;
    button.textContent = text;
    button.style.opacity = "1";
}

// =============================================
// FEEDBACK MANAGEMENT FUNCTIONS
// =============================================

// Load Feedback Table
function loadFeedbackTable(page = 1, search = "") {
    console.log("💬 Loading feedback data...", { page, search });
    
    const feedbackContainer = document.getElementById("userFeedback");
    if (!feedbackContainer) {
        console.log("❌ Feedback container not found");
        return;
    }

    const params = new URLSearchParams({ 
        feedback_table: 1,
        page: page,
        ajax: '1'
    });
    
    if (search) {
        params.append("search", search);
    }

    fetch(`${window.location.pathname}?${params.toString()}`, {
        headers: { "X-Requested-With": "XMLHttpRequest" }
    })
    .then(res => {
        if (!res.ok) throw new Error('Network response was not ok');
        return res.text();
    })
    .then(html => {
        console.log("✅ Feedback data loaded successfully");
        feedbackContainer.innerHTML = html;
        
        // Setup event listeners for the newly loaded content
        setupFeedbackEvents();
    })
    .catch(err => {
        console.error('❌ Error loading feedbacks:', err);
        feedbackContainer.innerHTML = `
            <div class="user-list-items">
                <h2 style="text-align:center; margin:20px 0; color:red;">Error Loading Feedbacks</h2>
                <div class="user-item">
                    <p style="text-align:center; color:red;">Failed to load feedback data: ${err.message}</p>
                </div>
            </div>
        `;
    });
}

function setupFeedbackEvents() {
    const feedbackContainer = document.getElementById("userFeedback");
    if (!feedbackContainer) return;

    // Search input handler
    const feedbackSearchInput = document.getElementById("feedbackSearchInput");
    if (feedbackSearchInput) {
        const newInput = feedbackSearchInput.cloneNode(true);
        feedbackSearchInput.parentNode.replaceChild(newInput, feedbackSearchInput);
        
        newInput.addEventListener("input", debounce(function(e) {
            console.log("🔍 Feedback search:", e.target.value);
            loadFeedbackTable(1, e.target.value);
        }, 500));
    }

    // Search button handler
    const feedbackSearchBtn = document.getElementById("feedbackSearchBtn");
    if (feedbackSearchBtn) {
        feedbackSearchBtn.addEventListener("click", function() {
            const searchInput = document.getElementById("feedbackSearchInput");
            loadFeedbackTable(1, searchInput?.value || "");
        });
    }

    // Pagination handler
    feedbackContainer.addEventListener("click", function(e) {
        const paginationLink = e.target.closest(".pagination a");
        if (paginationLink) {
            e.preventDefault();
            e.stopPropagation();
            const page = parseInt(paginationLink.getAttribute('data-page')) || 1;
            const search = paginationLink.getAttribute('data-search') || "";
            console.log("📄 Feedback pagination:", page, search);
            loadFeedbackTable(page, search);
        }

        // Remove feedback button
        const removeBtn = e.target.closest(".remove-feedback-btn");
        if (removeBtn) {
            e.preventDefault();
            e.stopPropagation();
            const feedbackId = removeBtn.getAttribute("data-feedback-id");
            if (confirm("Are you sure you want to remove this feedback?")) {
                removeFeedback(feedbackId, removeBtn);
            }
        }
    });
}

function removeFeedback(feedbackId, button) {
    if (!feedbackId) return;

    button.disabled = true;
    button.textContent = "Removing...";
    button.style.opacity = "0.6";

    fetch("", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "action=remove_feedback&feedback_id=" + feedbackId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, "success");
            const row = button.closest("tr");
            if (row) {
                row.style.backgroundColor = "#f8d7da";
                setTimeout(() => {
                    row.remove();
                    // Reload the current page to refresh data
                    const currentSearch = document.getElementById("feedbackSearchInput")?.value || "";
                    loadFeedbackTable(1, currentSearch);
                }, 1000);
            }
        } else {
            showNotification("Error: " + data.message, "error");
            resetButton(button, "Remove");
        }
    })
    .catch(err => {
        showNotification("Error: " + err.message, "error");
        resetButton(button, "Remove");
    });
}

// =============================================
// ENQUIRY MANAGEMENT FUNCTIONS
// =============================================

// Load Enquiry Table
function loadEnquiryTable(page = 1, search = "") {
    console.log("📧 Loading enquiry data...", { page, search });
    
    const enquiryContainer = document.getElementById("userEnquery");
    if (!enquiryContainer) {
        console.log("❌ Enquiry container not found");
        return;
    }

    const params = new URLSearchParams({ 
        enquiry_table: 1,
        page: page,
        ajax: '1'
    });
    
    if (search) {
        params.append("search", search);
    }

    fetch(`${window.location.pathname}?${params.toString()}`, {
        headers: { "X-Requested-With": "XMLHttpRequest" }
    })
    .then(res => {
        if (!res.ok) throw new Error('Network response was not ok');
        return res.text();
    })
    .then(html => {
        console.log("✅ Enquiry data loaded successfully");
        enquiryContainer.innerHTML = html;
        
        // Setup event listeners for the newly loaded content
        setupEnquiryEvents();
    })
    .catch(err => {
        console.error('❌ Error loading enquiries:', err);
        enquiryContainer.innerHTML = `
            <div class="user-list-items">
                <h2 style="text-align:center; margin:20px 0; color:red;">Error Loading Enquiries</h2>
                <div class="user-item">
                    <p style="text-align:center; color:red;">Failed to load enquiry data: ${err.message}</p>
                </div>
            </div>
        `;
    });
}

function setupEnquiryEvents() {
    const enquiryContainer = document.getElementById("userEnquery");
    if (!enquiryContainer) return;

    // Search input handler
    const enquirySearchInput = document.getElementById("enquirySearchInput");
    if (enquirySearchInput) {
        const newInput = enquirySearchInput.cloneNode(true);
        enquirySearchInput.parentNode.replaceChild(newInput, enquirySearchInput);
        
        newInput.addEventListener("input", debounce(function(e) {
            console.log("🔍 Enquiry search:", e.target.value);
            loadEnquiryTable(1, e.target.value);
        }, 500));
    }

    // Search button handler
    const enquirySearchBtn = document.getElementById("enquirySearchBtn");
    if (enquirySearchBtn) {
        enquirySearchBtn.addEventListener("click", function() {
            const searchInput = document.getElementById("enquirySearchInput");
            loadEnquiryTable(1, searchInput?.value || "");
        });
    }

    // Pagination handler
    enquiryContainer.addEventListener("click", function(e) {
        const paginationLink = e.target.closest(".pagination a");
        if (paginationLink) {
            e.preventDefault();
            e.stopPropagation();
            const page = parseInt(paginationLink.getAttribute('data-page')) || 1;
            const search = paginationLink.getAttribute('data-search') || "";
            console.log("📄 Enquiry pagination:", page, search);
            loadEnquiryTable(page, search);
        }

        // Remove enquiry button
        const removeBtn = e.target.closest(".remove-enquiry-btn");
        if (removeBtn) {
            e.preventDefault();
            e.stopPropagation();
            const enquiryId = removeBtn.getAttribute("data-enquiry-id");
            if (confirm("Are you sure you want to remove this enquiry?")) {
                removeEnquiry(enquiryId, removeBtn);
            }
        }
    });
}

function removeEnquiry(enquiryId, button) {
    if (!enquiryId) return;

    button.disabled = true;
    button.textContent = "Removing...";
    button.style.opacity = "0.6";

    fetch("", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "action=remove_enquiry&enquiry_id=" + enquiryId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, "success");
            const row = button.closest("tr");
            if (row) {
                row.style.backgroundColor = "#f8d7da";
                setTimeout(() => {
                    row.remove();
                    // Reload the current page to refresh data
                    const currentSearch = document.getElementById("enquirySearchInput")?.value || "";
                    loadEnquiryTable(1, currentSearch);
                }, 1000);
            }
        } else {
            showNotification("Error: " + data.message, "error");
            resetButton(button, "Remove");
        }
    })
    .catch(err => {
        showNotification("Error: " + err.message, "error");
        resetButton(button, "Remove");
    });
}

// =============================================
// SUBSCRIPTION MANAGEMENT FUNCTIONS
// =============================================

// Load Subscription Table
function loadSubscriptionTable(page = 1, search = "") {
    console.log("📧 Loading subscription data...", { page, search });
    
    const subscriptionContainer = document.getElementById("userSuscription");
    if (!subscriptionContainer) {
        console.log("❌ Subscription container not found");
        return;
    }

    const params = new URLSearchParams({ 
        subscription_table: 1,
        page: page,
        ajax: '1'
    });
    
    if (search) {
        params.append("search", search);
    }

    fetch(`${window.location.pathname}?${params.toString()}`, {
        headers: { "X-Requested-With": "XMLHttpRequest" }
    })
    .then(res => {
        if (!res.ok) throw new Error('Network response was not ok');
        return res.text();
    })
    .then(html => {
        console.log("✅ Subscription data loaded successfully");
        subscriptionContainer.innerHTML = html;
        
        // Setup event listeners for the newly loaded content
        setupSubscriptionEvents();
    })
    .catch(err => {
        console.error('❌ Error loading subscriptions:', err);
        subscriptionContainer.innerHTML = `
            <div class="user-list-items">
                <h2 style="text-align:center; margin:20px 0; color:red;">Error Loading Subscriptions</h2>
                <div class="user-item">
                    <p style="text-align:center; color:red;">Failed to load subscription data: ${err.message}</p>
                </div>
            </div>
        `;
    });
}

function setupSubscriptionEvents() {
    const subscriptionContainer = document.getElementById("userSuscription");
    if (!subscriptionContainer) return;

    // Search input handler
    const subscriptionSearchInput = document.getElementById("subscriptionSearchInput");
    if (subscriptionSearchInput) {
        const newInput = subscriptionSearchInput.cloneNode(true);
        subscriptionSearchInput.parentNode.replaceChild(newInput, subscriptionSearchInput);
        
        newInput.addEventListener("input", debounce(function(e) {
            console.log("🔍 Subscription search:", e.target.value);
            loadSubscriptionTable(1, e.target.value);
        }, 500));
    }

    // Search button handler
    const subscriptionSearchBtn = document.getElementById("subscriptionSearchBtn");
    if (subscriptionSearchBtn) {
        subscriptionSearchBtn.addEventListener("click", function() {
            const searchInput = document.getElementById("subscriptionSearchInput");
            loadSubscriptionTable(1, searchInput?.value || "");
        });
    }

    // Pagination handler
    subscriptionContainer.addEventListener("click", function(e) {
        const paginationLink = e.target.closest(".pagination a");
        if (paginationLink) {
            e.preventDefault();
            e.stopPropagation();
            const page = parseInt(paginationLink.getAttribute('data-page')) || 1;
            const search = paginationLink.getAttribute('data-search') || "";
            console.log("📄 Subscription pagination:", page, search);
            loadSubscriptionTable(page, search);
        }

        // Remove subscription button
        const removeBtn = e.target.closest(".remove-subscription-btn");
        if (removeBtn) {
            e.preventDefault();
            e.stopPropagation();
            const subscriptionId = removeBtn.getAttribute("data-subscription-id");
            const email = removeBtn.getAttribute("data-email");
            if (confirm(`Are you sure you want to remove subscription for: ${email}?`)) {
                removeSubscription(subscriptionId, removeBtn);
            }
        }
    });
}

function removeSubscription(subscriptionId, button) {
    if (!subscriptionId) return;

    button.disabled = true;
    button.textContent = "Removing...";
    button.style.opacity = "0.6";

    fetch("", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "action=remove_subscription&subscription_id=" + subscriptionId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, "success");
            const row = button.closest("tr");
            if (row) {
                row.style.backgroundColor = "#f8d7da";
                setTimeout(() => {
                    row.remove();
                    // Reload the current page to refresh data
                    const currentSearch = document.getElementById("subscriptionSearchInput")?.value || "";
                    loadSubscriptionTable(1, currentSearch);
                }, 1000);
            }
        } else {
            showNotification("Error: " + data.message, "error");
            resetButton(button, "Remove");
        }
    })
    .catch(err => {
        showNotification("Error: " + err.message, "error");
        resetButton(button, "Remove");
    });
}

// =============================================
// PAGINATION AND SEARCH FUNCTIONS
// =============================================

// Product List Pagination
function initDashboardSearchPagination() {
    console.log("Initializing product list pagination...");
    
    const dashContainer = document.getElementById("productsContainerDash");
    const dashSearchInput = document.getElementById("productSearchInput");

    function loadDashProducts(page = 1) {
        console.log("Loading products page:", page);
        const query = dashSearchInput ? dashSearchInput.value.trim() : "";
        const params = new URLSearchParams({ 
            page: page,
            ajax: '1'
        });
        
        if (query) params.append("product_code", query);

        fetch(`${window.location.pathname}?${params.toString()}`, {
            headers: { 
                "X-Requested-With": "XMLHttpRequest",
                "Cache-Control": "no-cache"
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.text();
        })
        .then(html => {
            console.log("Received HTML response for products");
            if (dashContainer) {
                dashContainer.innerHTML = html;
            }
        })
        .catch(err => {
            console.error('Error loading products:', err);
            showNotification('Error loading products: ' + err.message, 'error');
        });
    }

    // Search functionality for product list
    if (dashSearchInput) {
        dashSearchInput.addEventListener("input", debounce(() => {
            console.log("Product search input changed");
            loadDashProducts(1);
        }, 500));
    }

    // Event delegation for product list pagination
    document.addEventListener("click", function(e) {
        const productPageLink = e.target.closest("#productsContainerDash .pagination a");
        if (productPageLink) {
            e.preventDefault();
            const page = parseInt(productPageLink.getAttribute('data-page')) || 1;
            console.log("Product pagination clicked, page:", page);
            loadDashProducts(page);
        }
    });

    // Initial load
    if (dashContainer) loadDashProducts(1);
}

// Available Products Pagination and Search
function initAvailableSummaryPagination() {
    console.log("Initializing available products pagination...");
    
    const availableContainer = document.getElementById("availablesummary");
    if (!availableContainer) return;

    function loadAvailableTable(page = 1, search = "") {
        const params = new URLSearchParams({ 
            summary_table: 1,
            page: page,
            ajax: '1'
        });
        
        if (search) {
            params.append("search", search);
        }

        fetch(`${window.location.pathname}?${params.toString()}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(res => res.text())
        .then(html => {
            if (availableContainer) {
                availableContainer.innerHTML = html;
            }
        })
        .catch(err => console.error('Error loading available products:', err));
    }

    // Event delegation for both search and pagination
    availableContainer.addEventListener("input", debounce(function(e) {
        if (e.target.id === "summaryTablesearch") {
            loadAvailableTable(1, e.target.value);
        }
    }, 500));

    availableContainer.addEventListener("click", function(e) {
        if (e.target.id === "availableSearchBtn") {
            const searchInput = document.getElementById("summaryTablesearch");
            loadAvailableTable(1, searchInput?.value || "");
        }
        
        if (e.target.closest(".pagination a")) {
            e.preventDefault();
            const pageLink = e.target.closest(".pagination a");
            const page = parseInt(pageLink.getAttribute('data-page')) || 1;
            const search = pageLink.getAttribute('data-search') || "";
            loadAvailableTable(page, search);
        }
    });

    loadAvailableTable(1, "");
}

// Discount Products Pagination and Search
function initDiscountSummaryPagination() {
    console.log("Initializing discount products pagination...");
    
    const discountContainer = document.getElementById("discountSummary");
    if (!discountContainer) return;

    function loadDiscountProducts(page = 1, search = "") {
        const params = new URLSearchParams({ 
            discount_table: 1,
            page: page,
            ajax: '1'
        });
        
        if (search) {
            params.append("search", search);
        }

        fetch(`${window.location.pathname}?${params.toString()}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(res => res.text())
        .then(html => {
            if (discountContainer) {
                discountContainer.innerHTML = html;
            }
        })
        .catch(err => console.error('Error loading discount products:', err));
    }

    // Event delegation for both search and pagination
    discountContainer.addEventListener("input", debounce(function(e) {
        if (e.target.id === "discountSearchInput") {
            loadDiscountProducts(1, e.target.value);
        }
    }, 500));

    discountContainer.addEventListener("click", function(e) {
        if (e.target.id === "discountSearchBtn") {
            const searchInput = document.getElementById("discountSearchInput");
            loadDiscountProducts(1, searchInput?.value || "");
        }
        
        if (e.target.closest(".pagination a")) {
            e.preventDefault();
            const pageLink = e.target.closest(".pagination a");
            const page = parseInt(pageLink.getAttribute('data-page')) || 1;
            const search = pageLink.getAttribute('data-search') || "";
            loadDiscountProducts(page, search);
        }
    });

    loadDiscountProducts(1, "");
}

// Stock Alert Pagination
function initStockAlertPagination() {
    console.log("Initializing stock alert pagination...");
    
    const alertContainer = document.getElementById("alertSummary");
    if (!alertContainer) return;

    function loadAlertTable(page = 1) {
        const params = new URLSearchParams({ 
            page: page,
            ajax: '1'
        });

        fetch(`${window.location.pathname}?${params.toString()}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" },
        })
        .then(res => res.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, "text/html");

            // Only replace the inner table content
            const newItems = doc.querySelector("#alertSummary .summary-list-items .summary-item");
            const containerItems = alertContainer.querySelector(".summary-list-items");
            if (newItems && containerItems) {
                containerItems.innerHTML = newItems.outerHTML;
                
                // RE-INITIALIZE REORDER BUTTONS AFTER AJAX LOAD
                setTimeout(() => {
                    if (typeof reOrderPopUp === 'function') {
                        reOrderPopUp();
                    }
                }, 100);
            }
        })
        .catch(err => {
            console.error('Error loading stock alert:', err);
            showNotification('Error loading stock alert: ' + err.message, 'error');
        });
    }

    // Event delegation for stock alert pagination
    if (alertContainer) {
        alertContainer.addEventListener("click", (e) => {
            const link = e.target.closest(".pagination a");
            if (!link) return;
            e.preventDefault();
            const page = parseInt(link.getAttribute('data-page')) || 1;
            loadAlertTable(page);
        });
        loadAlertTable(1);
    }
}

// Ordered Summary Pagination
function initOrderedSummaryPagination() {
    console.log("Initializing ordered summary pagination...");
    
    const orderedContainer = document.getElementById("orderedSummary");
    if (!orderedContainer) return;

    const searchInput = document.getElementById("orderedSearchInput");

    function loadOrderedTable(page = 1) {
        const query = searchInput ? searchInput.value.trim() : "";
        const params = new URLSearchParams({ 
            page: page,
            ajax: '1'
        });
        if (query) params.append("product_code", query);

        fetch(`${window.location.pathname}?${params.toString()}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" },
        })
        .then(res => res.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, "text/html");

            const newItems = doc.querySelector("#orderedSummary .summary-list-items .summary-item");
            const containerItems = orderedContainer.querySelector(".summary-list-items");
            if (newItems && containerItems) {
                containerItems.innerHTML = newItems.outerHTML;
            }
        })
        .catch(err => {
            console.error('Error loading orders:', err);
            showNotification('Error loading orders: ' + err.message, 'error');
        });
    }

    if (searchInput) {
        searchInput.addEventListener("input", debounce(() => loadOrderedTable(1), 500));
    }

    // Event delegation for ordered summary pagination
    orderedContainer.addEventListener("click", (e) => {
        const link = e.target.closest(".pagination a");
        if (!link) return;
        e.preventDefault();
        const page = parseInt(link.getAttribute('data-page')) || 1;
        loadOrderedTable(page);
    });

    // initial load
    loadOrderedTable(1);
}

// Sold Products Management
function initAdminOrderManagement() {
    console.log("Initializing admin order management...");
    
    const globalContainer = document.body;

    // Load Sold Table
    function loadSoldTable(page = 1) {
        const searchInput = document.getElementById("soldSearchInput");
        const query = searchInput ? searchInput.value.trim() : "";
        const params = new URLSearchParams({ 
            sold_page: page,
            ajax: '1'
        });
        if (query) params.append("sold_product_code", query);

        fetch(`${window.location.pathname}?${params.toString()}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(res => res.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, "text/html");
            const newItems = doc.querySelector("#soldSummary .summary-list-items");
            const container = document.getElementById("soldSummary");
            if (newItems && container) {
                container.querySelector(".summary-list-items").outerHTML = newItems.outerHTML;
            }
        })
        .catch(err => {
            console.error('Error loading sold items:', err);
            showNotification('Error loading sold items: ' + err.message, 'error');
        });
    }

    // Search for sold products
    const soldSearchInput = document.getElementById("soldSearchInput");
    if (soldSearchInput) {
        soldSearchInput.addEventListener("input", debounce(() => loadSoldTable(1), 500));
    }

    // Global click handler for actions
    globalContainer.addEventListener('click', e => {
        // Sold products pagination
        const soldPageLink = e.target.closest("#soldSummary .pagination a");
        if (soldPageLink) {
            e.preventDefault();
            const page = parseInt(soldPageLink.getAttribute('data-page')) || 1;
            loadSoldTable(page);
            return;
        }

        // Got It Button
        const gotItBtn = e.target.closest(".gotit-btn");
        if (gotItBtn) {
            const orderId = gotItBtn.getAttribute("data-order-id");
            console.log("Got It clicked - Order ID:", orderId);
            moveOrderToSold(orderId, gotItBtn);
            return;
        }

        // Remove Sold Record
        const removeBtn = e.target.closest(".remove-btn");
        if (removeBtn) {
            const soldId = removeBtn.getAttribute("data-sold-id");
            removeSoldRecord(soldId, removeBtn);
            return;
        }
    });

    // Move Order to Sold
    function moveOrderToSold(orderId, button) {
        if (!confirm('Are you sure you want to mark this order as "Got It"? This will move it to sold records.')) {
            return;
        }

        console.log("Moving order to sold:", orderId);

        button.disabled = true;
        button.textContent = "Processing...";
        button.style.opacity = "0.6";

        fetch("", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "action=gotit&order_id=" + orderId
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.json();
        })
        .then(data => {
            console.log("Response:", data);
            if (data.success) {
                showNotification(data.message, "success");
                const row = button.closest("tr");
                if (row) {
                    row.style.backgroundColor = "#d4edda";
                    setTimeout(() => {
                        row.remove();
                        // Reload ordered table
                        initOrderedSummaryPagination();
                    }, 1000);
                }
            } else {
                showNotification("Error: " + data.message, "error");
                resetButton(button, "Got It");
            }
        })
        .catch(err => {
            console.error("Fetch error:", err);
            showNotification("Error: " + err.message, "error");
            resetButton(button, "Got It");
        });
    }

    // Remove Sold Record
    function removeSoldRecord(soldId, button) {
        if (!confirm("Are you sure you want to remove this sold record? This action cannot be undone.")) {
            return;
        }

        button.disabled = true;
        button.textContent = "Removing...";
        button.style.opacity = "0.6";

        fetch("", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "action=remove_sold&sold_id=" + soldId
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, "success");
                const row = button.closest("tr");
                if (row) {
                    row.style.backgroundColor = "#f8d7da";
                    setTimeout(() => {
                        row.remove();
                        // Reload sold table
                        loadSoldTable(1);
                    }, 1000);
                }
            } else {
                showNotification("Error: " + data.message, "error");
                resetButton(button, "Remove");
            }
        })
        .catch(err => {
            showNotification("Error: " + err.message, "error");
            resetButton(button, "Remove");
        });
    }

    // Initial load
    loadSoldTable(1);
}

// =============================================
// OTHER FUNCTIONALITIES
// =============================================

// Fixed Reorder Button Functionality with AJAX Support
function reOrderPopUp() {
    console.log("Initializing reorder popup functionality...");
    
    const popupForReorder = document.querySelector(".popup-for-reorder");
    const closePopupReorderForm = document.querySelector(".close-popup-reorder-form");

    if (!popupForReorder) {
        console.log("Reorder popup not found");
        return;
    }

    // Function to initialize reorder buttons (can be called multiple times)
    function initReorderButtons() {
        const alertContainer = document.getElementById("alertSummary");
        if (!alertContainer) {
            console.log("Alert container not found for reorder buttons");
            return;
        }
        
        console.log("Initializing reorder buttons...");
        
        // Use event delegation for dynamically loaded buttons
        alertContainer.addEventListener("click", function(e) {
            const btn = e.target.closest(".reOrder");
            if (!btn) return; 
            e.preventDefault();

            console.log("Reorder button clicked:", btn.dataset);

            // Show popup
            popupForReorder.style.display = "flex";

            // Populate fields with ERROR HANDLING
            try {
                const productId = document.getElementById("popup-product-id");
                const productType = document.getElementById("product-type");
                const productName = document.getElementById("product-name");
                const productCode = document.getElementById("product-code");
                const availableCountTag = document.getElementById("available-count");
                const reorderCountInput = document.getElementById("reorder-count");

                if (productId) productId.value = btn.dataset.id || '';
                if (productType) productType.value = btn.dataset.type || '';
                if (productName) productName.value = btn.dataset.name || '';
                if (productCode) productCode.value = btn.dataset.code || '';

                // Show available stock in red
                if (availableCountTag) {
                    availableCountTag.innerHTML = 'Available: <span style="color:red; font-weight:bold;">' + (btn.dataset.available || '0') + '</span>';
                }

                // Clear and focus reorder input
                if (reorderCountInput) {
                    reorderCountInput.value = "";
                    reorderCountInput.focus();
                }
            } catch (error) {
                console.error("Error populating reorder form:", error);
                showNotification("Error loading product details", "error");
            }
        });
    }

    // Close popup
    if (closePopupReorderForm) {
        closePopupReorderForm.addEventListener("click", function () {
            popupForReorder.style.display = "none";
        });
    }

    // Close popup when clicking outside
    popupForReorder.addEventListener("click", function(e) {
        if (e.target === popupForReorder) {
            popupForReorder.style.display = "none";
        }
    });

    // Clear form handler
    const clearBtn = document.querySelector(".popup-for-reorder button[type='reset']");
    if (clearBtn) {
        clearBtn.addEventListener("click", function (e) {
            e.preventDefault();
            const reorderCountInput = document.getElementById("reorder-count");
            if (reorderCountInput) reorderCountInput.value = "";
        });
    }

    // Form submission handler
    const form = document.querySelector(".popup-for-reorder .form");
    if (form) {
        form.addEventListener("submit", function(e) {
            const reorderCount = document.getElementById("reorder-count").value;
            if (!reorderCount || reorderCount <= 0) {
                e.preventDefault();
                showNotification("Please enter a valid reorder count", "error");
                return;
            }
            showNotification("Reorder submitted successfully!", "success");
        });
    }

    // Initial setup
    initReorderButtons();
    
    // Re-initialize when stock alert section is shown
    document.addEventListener('click', function(e) {
        if (e.target.closest('.alertSummary')) {
            setTimeout(initReorderButtons, 1000);
        }
    });
}

// Select Option Functionality
function selectOption() {
    console.log("Initializing select option functionality...");
    
    const productData = {
        electronics: [
            "Washing Machine",
            "Freezers",
            "Air Conditioner",
            "Air Cooler",
        ],
        it: [
            "Laptops",
            "Phones",
            "Tablet",
            "Printers",
            "Mouse",
            "Keyboard",
            "Hard disks",
        ],
        appliances: [
            "Iron",
            "Fans",
            "Alarm Clocks",
            "Wall Clocks",
            "Lighting Items",
            "Gas Cooker",
            "Rice Cooker",
            "Mixer/Blender",
            "Flasks",
            "Electric Ovens",
            "Gas Ovens",
            "Water Heater",
        ],
        tvaudio: [
            "Antenna",
            "Smart Home Device",
            "Speakers",
            "Audio System",
            "Wifi Broadband",
            "TV",
        ],
        furniture: [
            "Sofa Sets",
            "Dining Tables",
            "Study Table",
            "Center Table",
            "Ironing Table",
            "TV Stands",
            "Beds",
            "Bedsheets",
            "Pillows",
            "Single Door Cupboard",
            "Double Door Cupboard",
            "Triple Door Cupboard",
            "Mattress",
            "Cushions",
            "Office Table",
            "Office Chairs",
            "Office Cupboard",
            "Office Materials",
            "Plastic Chair Sets",
            "Plastic Table",
        ],
        barnds: [
            "Singer",
            "Sony",
            "Dell",
            "HP",
            "Samsung",
            "Arpico",
            "Damro",
            "Sisil",
            "Richsonic",
            "LG",
            "Acer",
        ],
    };

    const typeSelect = document.getElementById("product-type");
    const nameInput = document.getElementById("product-name");
    const listDiv = document.getElementById("autocomplete-list");

    let currentOptions = [];

    if (!typeSelect || !nameInput || !listDiv) return;

    typeSelect.addEventListener("change", function () {
        const selectedType = this.value;
        currentOptions = productData[selectedType] || [];
        nameInput.value = "";
        renderList("");
    });

    nameInput.addEventListener("input", function () {
        renderList(this.value);
    });

    nameInput.addEventListener("focus", function () {
        renderList("");
    });

    function renderList(filter) {
        listDiv.innerHTML = "";
        const val = filter.toLowerCase();

        const filtered = currentOptions.filter((item) =>
            item.toLowerCase().includes(val)
        );

        if (filtered.length === 0) {
            listDiv.style.display = "none";
            return;
        }

        filtered.forEach((item) => {
            const div = document.createElement("div");
            div.textContent = item;
            div.addEventListener("click", function () {
                nameInput.value = item;
                listDiv.style.display = "none";
            });
            listDiv.appendChild(div);
        });

        listDiv.style.display = "block";
    }

    document.addEventListener("click", function (e) {
        if (!e.target.closest(".floating-label")) {
            listDiv.style.display = "none";
        }
    });
}

// Discount Display Functionality
function discountDisplay() {
    console.log("Initializing discount display functionality...");
    
    const offer = document.getElementById("offer");
    const sale = document.getElementById("sale");
    const discountSections = document.querySelectorAll(".discount-section");
    const sellingPrice = document.getElementById("selling-price");
    const discount = document.getElementById("discount");
    const discountPrice = document.getElementById("discount-price");
    const form = document.querySelector('form');

    function calculateDiscount() {
        let sp = parseFloat(sellingPrice.value) || 0;
        let disc = parseFloat(discount.value) || 0;
        if (sp && disc) {
            discountPrice.value = (sp - (sp * disc) / 100).toFixed(2);
        } else {
            discountPrice.value = "";
        }
    }

    function toggleDiscountSection(value) {
        if (value === "Yes") {
            discountSections.forEach(el => el.classList.add("show"));
            if (sale) {
                sale.required = true;
                if (!sale.value) sale.value = "";
            }
            if (discount) discount.required = true;
            if (discountPrice) discountPrice.required = true;
        } else {
            discountSections.forEach(el => el.classList.remove("show"));
            if (sale) {
                sale.required = false;
                if (!sale.value) sale.value = "No";
            }
            if (discount) discount.required = false;
            if (discountPrice) discountPrice.required = false;
            if (!discount.value) discount.value = "";
            if (!discountPrice.value) discountPrice.value = "";
        }
    }

    // Run once on page load
    if (offer) toggleDiscountSection(offer.value);

    // Run on offer change
    if (offer) {
        offer.addEventListener("change", function () {
            toggleDiscountSection(this.value);
        });
    }

    // Run on discount input
    if (discount) {
        discount.addEventListener("input", calculateDiscount);
        discount.addEventListener("blur", calculateDiscount);
    }

    // Ensure auto-filled Discount Price is submitted
    if (form) {
        form.addEventListener('submit', function(e) {
            if (offer && offer.value === "Yes") {
                calculateDiscount();
            }
        });
    }
}

// ==================== DASHBOARD CHARTS SYSTEM ====================
function initDashboardChartsSystem() {
    // Chart instances storage
    window.chartInstances = {};

    // Initialize everything
    function initDashboardCharts() {
        // Initialize chart controls
        initChartControls();

        // Load default chart
        loadChartData('sales');

        // Add resize listener for charts
        window.addEventListener('resize', handleChartResize);
    }

    function handleChartResize() {
        // Re-render all active charts on resize
        Object.keys(window.chartInstances).forEach(chartId => {
            if (window.chartInstances[chartId]) {
                window.chartInstances[chartId].resize();
            }
        });
    }

    function initChartControls() {
        const chartBtns = document.querySelectorAll('.chart-btn');

        chartBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                // Update active button
                chartBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // Hide all charts
                document.querySelectorAll('.chart-container canvas').forEach(canvas => {
                    canvas.style.display = 'none';
                });

                // Load selected chart
                const chartType = this.getAttribute('data-chart');
                loadChartData(chartType);
            });
        });
    }

    async function loadChartData(chartType) {
        try {
            console.log('Loading chart data for:', chartType);

            const response = await fetch(`../Admin Panel/chart_data.php?chart_type=${chartType}`);

            if (!response.ok) {
                throw new Error('Network response was not ok');
            }

            const responseText = await response.text();
            const data = JSON.parse(responseText);

            // Show the appropriate canvas
            const canvasId = `${chartType}Chart`;
            const canvas = document.getElementById(canvasId);
            if (!canvas) {
                console.error('Canvas not found:', canvasId);
                return;
            }

            canvas.style.display = 'block';

            // Destroy existing chart if it exists
            if (window.chartInstances[canvasId]) {
                window.chartInstances[canvasId].destroy();
            }

            // Create new chart based on type
            switch (chartType) {
                case 'sales':
                    createSalesChart(canvas, data);
                    break;
                case 'inventory':
                    createInventoryChart(canvas, data);
                    break;
                case 'products':
                    createProductsChart(canvas, data);
                    break;
                case 'revenue':
                    createRevenueChart(canvas, data);
                    break;
            }

            console.log('Chart created successfully:', chartType);

        } catch (error) {
            console.error('Error loading chart data:', error);
            // Show demo data as fallback
            showDemoChart(chartType);
        }
    }

    function getResponsiveChartOptions(title, yAxisLabel, chartType = 'bar') {
        const isMobile = window.innerWidth <= 768;
        const isSmallMobile = window.innerWidth <= 480;

        return {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                title: {
                    display: true,
                    text: title,
                    font: {
                        size: isSmallMobile ? 14 : isMobile ? 16 : 18
                    }
                },
                legend: {
                    position: isMobile ? 'top' : 'top',
                    labels: {
                        boxWidth: isSmallMobile ? 12 : 16,
                        font: {
                            size: isSmallMobile ? 10 : isMobile ? 12 : 14
                        },
                        padding: isSmallMobile ? 10 : 15
                    }
                },
                tooltip: {
                    bodyFont: {
                        size: isSmallMobile ? 10 : 12
                    },
                    titleFont: {
                        size: isSmallMobile ? 10 : 12
                    },
                    padding: isSmallMobile ? 8 : 12,
                    callbacks: {
                        label: function (context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                if (yAxisLabel === 'Rs') {
                                    label += 'Rs ' + context.parsed.y.toLocaleString();
                                } else {
                                    label += context.parsed.y.toLocaleString();
                                }
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        font: {
                            size: isSmallMobile ? 10 : isMobile ? 11 : 12
                        },
                        maxRotation: isSmallMobile ? 45 : 0
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: !isSmallMobile,
                        text: yAxisLabel,
                        font: {
                            size: isSmallMobile ? 10 : 12
                        }
                    },
                    ticks: {
                        font: {
                            size: isSmallMobile ? 10 : 11
                        },
                        callback: function (value) {
                            if (yAxisLabel === 'Rs') {
                                if (isSmallMobile && value >= 100000) {
                                    return 'Rs' + (value / 1000).toFixed(0) + 'K';
                                }
                                return 'Rs ' + value.toLocaleString();
                            }
                            return value.toLocaleString();
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: chartType === 'bar',
                    position: 'right',
                    title: {
                        display: !isSmallMobile,
                        text: 'Units',
                        font: {
                            size: isSmallMobile ? 10 : 12
                        }
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                    ticks: {
                        font: {
                            size: isSmallMobile ? 10 : 11
                        }
                    }
                }
            }
        };
    }

    function createSalesChart(canvas, data) {
        const ctx = canvas.getContext('2d');
        window.chartInstances.salesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Total Sales (Rs)',
                    data: data.sales,
                    backgroundColor: 'rgba(220, 38, 38, 0.7)',
                    borderColor: 'rgba(220, 38, 38, 1)',
                    borderWidth: 2,
                    borderRadius: 5,
                    yAxisID: 'y'
                }, {
                    label: 'Transactions',
                    data: data.transactions,
                    type: 'line',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    yAxisID: 'y1'
                }]
            },
            options: getResponsiveChartOptions('Monthly Sales Performance', 'Rs', 'bar')
        });
    }

    function createInventoryChart(canvas, data) {
        const ctx = canvas.getContext('2d');
        const isMobile = window.innerWidth <= 768;

        window.chartInstances.inventoryChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.quantities,
                    backgroundColor: [
                        'rgba(220, 38, 38, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(14, 165, 233, 0.8)'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: isMobile ? 'bottom' : 'right',
                        labels: {
                            boxWidth: 12,
                            font: {
                                size: window.innerWidth <= 480 ? 10 : 12
                            },
                            padding: 15
                        }
                    },
                    title: {
                        display: true,
                        text: 'Inventory by Category',
                        font: {
                            size: window.innerWidth <= 480 ? 14 : 16
                        }
                    },
                    tooltip: {
                        bodyFont: {
                            size: window.innerWidth <= 480 ? 10 : 12
                        },
                        callbacks: {
                            label: function (context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} units (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    function createProductsChart(canvas, data) {
        const ctx = canvas.getContext('2d');
        window.chartInstances.productsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Units Sold',
                    data: data.sold,
                    backgroundColor: 'rgba(220, 38, 38, 0.7)',
                    borderColor: 'rgba(220, 38, 38, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                }, {
                    label: 'Revenue (Rs)',
                    data: data.revenue,
                    backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    borderRadius: 5,
                    yAxisID: 'y1'
                }]
            },
            options: getResponsiveChartOptions('Top Selling Products', 'Units', 'bar')
        });
    }

    function createRevenueChart(canvas, data) {
        const ctx = canvas.getContext('2d');
        window.chartInstances.revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Income (Rs)',
                    data: data.income,
                    borderColor: 'rgba(16, 185, 129, 1)',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Cost (Rs)',
                    data: data.cost,
                    borderColor: 'rgba(220, 38, 38, 1)',
                    backgroundColor: 'rgba(220, 38, 38, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Profit (Rs)',
                    data: data.profit,
                    borderColor: 'rgba(59, 130, 246, 1)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    borderDash: [5, 5],
                    fill: false
                }]
            },
            options: getResponsiveChartOptions('Revenue vs Cost Analysis', 'Rs', 'line')
        });
    }

    // Demo data fallback
    function showDemoChart(chartType) {
        const demoData = {
            'sales': {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                sales: [120000, 190000, 150000, 180000, 220000, 250000],
                transactions: [15, 22, 18, 25, 30, 28]
            },
            'inventory': {
                labels: ['Electronics', 'Furniture', 'IT', 'Appliances', 'TV/Audio'],
                quantities: [45, 32, 28, 50, 22]
            },
            'products': {
                labels: ['Laptop Dell', 'Sofa Set', 'TV Sony', 'Washing Mach', 'Mobile'],
                sold: [25, 18, 15, 12, 8],
                revenue: [450000, 270000, 345000, 180000, 120000]
            },
            'revenue': {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                income: [450000, 520000, 480000, 550000, 620000, 580000],
                cost: [270000, 312000, 288000, 330000, 372000, 348000],
                profit: [180000, 208000, 192000, 220000, 248000, 232000]
            }
        };

        const canvas = document.getElementById(`${chartType}Chart`);
        if (!canvas) return;

        canvas.style.display = 'block';

        if (window.chartInstances[`${chartType}Chart`]) {
            window.chartInstances[`${chartType}Chart`].destroy();
        }

        const data = demoData[chartType];

        switch (chartType) {
            case 'sales':
                createSalesChart(canvas, data);
                break;
            case 'inventory':
                createInventoryChart(canvas, data);
                break;
            case 'products':
                createProductsChart(canvas, data);
                break;
            case 'revenue':
                createRevenueChart(canvas, data);
                break;
        }
    }

    // Start the chart system
    initDashboardCharts();
}

// =============================================
// MAIN INITIALIZATION FUNCTION
// =============================================

function initDashboard() {
    console.log("🚀 Initializing dashboard with all fixes...");
    
    // Initialize navigation
    initDashboardSections();
    initStaffPage();
    initPromotionLink();
    initNewProduct();
    initProductDetailsLinks();
    partnerDisplay();
    homeLocation();
    adminLocation();
    initDashboardChartsSystem();

    // Initialize pagination and search
    initDashboardSearchPagination();
    initAvailableSummaryPagination();
    initDiscountSummaryPagination();
    initStockAlertPagination();
    initOrderedSummaryPagination();
    initAdminOrderManagement();

    // Initialize calculations with ERROR HANDLING
    try {
        updateMonthlyTotal();
        updateIncomeTotal();
        updateCostTotal();
        updateProfits();
    } catch (error) {
        console.log("Calculation functions skipped:", error.message);
    }

    // Initialize other functionalities
    reOrderPopUp();
    selectOption();
    
    console.log("✅ Dashboard initialization complete with all fixes!");
}

// =============================================
// EXISTING COMPATIBILITY FUNCTIONS
// =============================================

function teamMSlider() {
    if (typeof Swiper !== 'undefined') {
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    }
}

function aosInit() {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            mirror: false
        });
    }
}

function scrollWindow() {
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

function lightsliderOption() {
    if (typeof jQuery !== 'undefined' && jQuery().lightSlider) {
        $("#adaptive").lightSlider({
            adaptiveHeight: true,
            auto: true,
            item: 1,
            slideMargin: 0,
            loop: true
        });
    }
}

function vedioScrollAutoOf() {
    const videos = document.querySelectorAll('video');
    videos.forEach(video => {
        video.addEventListener('play', function() {
            videos.forEach(otherVideo => {
                if (otherVideo !== video) {
                    otherVideo.pause();
                }
            });
        });
    });
}

function searchFilterWindow() {
    const searchInput = document.getElementById('searchInput');
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            // Your search filtering logic here
        });
    }
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            // Your filter logic here
        });
    });
}

// Promotion Management Function
function initPromotionManagement() {
    const menuItems = document.querySelectorAll('.menu-item');
    const contentSections = document.querySelectorAll('.content-section');
    
    // File upload handlers
    document.querySelectorAll('.upload-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            this.previousElementSibling.click();
        });
    });
    
    document.querySelectorAll('.file-input').forEach(input => {
        input.addEventListener('change', function(e) {
            const fileName = this.files[0]?.name || 'No file chosen';
            const btn = this.nextElementSibling;
            if (btn && btn.classList.contains('.upload-btn')) {
                btn.innerHTML = `<i class="fas fa-check"></i> ${fileName.substring(0, 20)}${fileName.length > 20 ? '...' : ''}`;
                btn.style.background = '#10b981';
            }
        });
    });
    
    // File upload area click handler
    document.querySelectorAll('.file-upload-area').forEach(area => {
        const input = area.querySelector('.file-input');
        input.addEventListener('change', function(e) {
            if (this.files[0]) {
                area.style.borderColor = '#10b981';
                area.style.background = '#f0fdf4';
                area.innerHTML = `<i class="fas fa-check" style="color: #10b981;"></i><p>${this.files[0].name}</p>`;
            }
        });
    });
    
    // Menu item click handlers
    menuItems.forEach(item => {
        item.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            
            // Update active states
            menuItems.forEach(i => i.classList.remove('active'));
            contentSections.forEach(section => section.classList.remove('active'));
            
            this.classList.add('active');
            document.getElementById(targetId).classList.add('active');
        });
    });

    // Brand actions
    document.querySelectorAll('.action-btn.delete').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const brandCard = this.closest('.brand-card');
            if (confirm('Are you sure you want to delete this brand?')) {
                brandCard.style.opacity = '0';
                setTimeout(() => brandCard.remove(), 300);
            }
        });
    });

    document.querySelectorAll('.action-btn.edit').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const brandCard = this.closest('.brand-card');
            const brandName = brandCard.querySelector('h5').textContent;
            const newName = prompt('Edit brand name:', brandName);
            if (newName) {
                brandCard.querySelector('h5').textContent = newName;
            }
        });
    });
}


// =============================================
// GLOBAL EXPORTS FOR DEBUGGING
// =============================================

window.initDashboard = initDashboard;
window.showNotification = showNotification;
window.loadUserTable = loadUserTable;
window.loadFeedbackTable = loadFeedbackTable;
window.loadEnquiryTable = loadEnquiryTable;
window.loadSubscriptionTable = loadSubscriptionTable;

console.log("🎯 admin.js loaded successfully!");

// Auto-initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log("📄 DOM fully loaded, initializing dashboard...");
    if (typeof initDashboard === 'function') {
        initDashboard();
    }
});