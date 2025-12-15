// =================== POPUP HANDLING ===================
function popupMenu() {
  const orderBtn = document.querySelectorAll(".order");
  const popupMenus = document.querySelectorAll(".popup-menu");
  const cancelOrderBtns = document.querySelectorAll(
    ".cancel-order-btn, .cancel-order-btn"
  );
  const confirmBtns = document.querySelectorAll(".confirm");
  const cancelFormBtns = document.querySelectorAll(".cancel-form-btn");
  const closeSuccessBtns = document.querySelectorAll(".close-success-popup");

  // Show first popup (Confirmation popup)
  orderBtn.forEach((btn, index) => {
    btn.addEventListener("click", () => {
      if (popupMenus[index]) {
        popupMenus[index].style.display = "flex";
        document.body.classList.add("scroll-lock");
      }
    });
  });

  // Cancel first popup (Confirmation popup)
  cancelOrderBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const popup = btn.closest(".popup-menu");
      if (popup) {
        popup.style.display = "none";
        document.body.classList.remove("scroll-lock");
      }
    });
  });

  // Confirm → show form popup
  confirmBtns.forEach((btn, index) => {
    btn.addEventListener("click", () => {
      const formPopup = document.querySelectorAll(".popup-menu-confirm")[index];
      if (formPopup) {
        formPopup.style.display = "flex";
        const firstPopup = btn.closest(".popup-menu");
        if (firstPopup) firstPopup.style.display = "none";
      }
    });
  });

  // Cancel form popup
  cancelFormBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const formPopup = btn.closest(".popup-menu-confirm");
      if (formPopup) {
        formPopup.style.display = "none";
        document.body.classList.remove("scroll-lock");
      }
    });
  });

  // Close success popup
  closeSuccessBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const successPopup = btn.closest(".popup-menu-letter");
      if (successPopup) {
        successPopup.style.display = "none";
        document.body.classList.remove("scroll-lock");
      }
    });
  });

  // Close popups when clicking outside
  document.addEventListener('click', function(e) {
    if (e.target.classList.contains('popup-menu') || 
        e.target.classList.contains('popup-menu-confirm') || 
        e.target.classList.contains('popup-menu-letter')) {
      e.target.style.display = 'none';
      document.body.classList.remove("scroll-lock");
    }
  });
}

// =================== ORDER SYSTEM ===================
function initOrderSystem() {
  const orderForm = document.getElementById("orderForm");
  const successPopup = document.getElementById("successPopup");
  const confirmPopup = document.getElementById("confirmPopup");
  const orderFormPopup = document.getElementById("orderFormPopup");

  if (!orderForm) return;

  // ===== Prevent double submit =====
  if (!orderForm.dataset.bound) {
    orderForm.dataset.bound = true;

    let isSubmitting = false;

    orderForm.addEventListener("submit", function (e) {
      e.preventDefault();
      if (isSubmitting) {
        alert("Please wait, your order is being processed...");
        return;
      }
      isSubmitting = true;

      // Show loading state
      const submitBtn = orderForm.querySelector('.order-Deatils-submit');
      const originalText = submitBtn.textContent;
      submitBtn.textContent = "Processing...";
      submitBtn.disabled = true;

      const name = orderForm.querySelector("[name='name']").value.trim();
      const phone = orderForm.querySelector("[name='phone']").value.trim();
      const nic = orderForm.querySelector("[name='nic']").value.trim();
      const address = orderForm.querySelector("[name='address']").value.trim();
      const nicFile = orderForm.querySelector("[name='nic_file']").files[0];
      const billFile = orderForm.querySelector("[name='bill_file']").files[0];

      if (!name || !phone || !nic || !address || !nicFile || !billFile) {
        alert("Please fill all fields and attach required files.");
        isSubmitting = false;
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
        return;
      }

      const formData = new FormData(orderForm);

      fetch("ProductDetails.php", {
        method: "POST",
        body: formData
      })
        .then((res) => {
          if (!res.ok) {
            throw new Error('Network response was not ok');
          }
          return res.json();
        })
        .then((data) => {
          isSubmitting = false;
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;

          if (data.status === "success") {
            // Fill success popup with actual data
            document.getElementById("success-order-id").textContent = data.order_id;
            document.getElementById("success-product-name").textContent = data.product_name;
            document.getElementById("success-product-code").textContent = data.product_code;
            document.getElementById("success-customer-name").textContent = data.name;
            document.getElementById("success-customer-phone").textContent = data.phone;
            document.getElementById("success-customer-address").textContent = data.address;

            // Hide form popup and show success popup
            if (orderFormPopup) orderFormPopup.style.display = "none";
            
            // Show success popup with download button
            if (successPopup) {
              successPopup.style.display = "flex";
              document.body.classList.add("scroll-lock");
            }
            
            // Reset form
            orderForm.reset();
          } else {
            alert("Error: " + data.message);
          }
        })
        .catch((err) => {
          console.error("Order submission error:", err);
          isSubmitting = false;
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;
          alert("Something went wrong! Please check your connection and try again.");
        });
    });
  }

  // ===== PDF Download (bind only once) =====
  const downloadBtn = document.querySelector(".download-letter");
  if (downloadBtn && !downloadBtn.dataset.bound) {
    downloadBtn.dataset.bound = true;

    downloadBtn.addEventListener("click", function () {
      const orderDetails = successPopup.querySelector(".order-details").innerHTML;
      const productName = document.getElementById("success-product-name").textContent;
      const orderId = document.getElementById("success-order-id").textContent;
      const today = new Date();
      const formattedDate = `${today.getDate().toString().padStart(2, "0")}-${(
        today.getMonth() + 1
      )
        .toString()
        .padStart(2, "0")}-${today.getFullYear()}`;

      const pdfHTML = `
        <div style="padding:25px;font-family:Arial,sans-serif;background:white;max-width:600px;margin:0 auto;">
          <div style="text-align:center;margin-bottom:20px;border-bottom:2px solid #e74c3c;padding-bottom:15px;">
            <h1 style="margin:0;color:#333;">
              <span style="color:#e74c3c;">D</span> MEGA 
              <span style="color:#e74c3c;">STORE</span>
            </h1>
            <p style="margin:5px 0 0 0;color:#666;font-size:14px;">Your Trusted Home Appliance Partner</p>
          </div>
          
          <h2 style="text-align:center;color:#2c3e50;margin-bottom:20px;">Order Confirmation Receipt</h2>
          
          <div style="background:#f8f9fa;padding:15px;border-radius:8px;margin-bottom:20px;">
            <h3 style="margin-top:0;color:#2c3e50;">Order Details</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <div><strong>Order ID:</strong> ${orderId}</div>
              <div><strong>Date:</strong> ${formattedDate}</div>
              <div><strong>Product:</strong> ${productName}</div>
            </div>
          </div>

          <div style="background:#f8f9fa;padding:15px;border-radius:8px;margin-bottom:20px;">
            <h3 style="margin-top:0;color:#2c3e50;">Customer Information</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <div><strong>Name:</strong> ${document.getElementById("success-customer-name").textContent}</div>
              <div><strong>Phone:</strong> ${document.getElementById("success-customer-phone").textContent}</div>
              <div><strong>Address:</strong> ${document.getElementById("success-customer-address").textContent}</div>
            </div>
          </div>

          <div style="background:#e8f5e8;padding:15px;border-radius:8px;margin-bottom:20px;border-left:4px solid #27ae60;">
            <h3 style="margin-top:0;color:#27ae60;">Next Steps</h3>
            <ul style="margin:0;padding-left:20px;">
              <li>Our team will contact you within 24 hours to confirm your order</li>
              <li>Please keep your NIC and bill documents ready for verification</li>
              <li>You can collect your product from our store or choose delivery</li>
              <li>Payment will be collected upon delivery/collection</li>
            </ul>
          </div>

          <div style="text-align:center;margin-top:25px;padding-top:15px;border-top:1px solid #ddd;">
            <p style="margin:0;color:#666;font-size:14px;">
              Thank you for choosing <strong>D Mega Store</strong>!<br>
              For any queries, contact us at +94 111454545
            </p>
          </div>
        </div>
      `;

      const tempDiv = document.createElement("div");
      tempDiv.innerHTML = pdfHTML;
      document.body.appendChild(tempDiv);
      document.body.classList.add("scroll-lock");

      // Use product name in filename
      const safeFileName = productName.replace(/\s+/g, "_");
      
      // Show loading for PDF generation
      const originalDownloadText = downloadBtn.textContent;
      downloadBtn.textContent = "Generating PDF...";
      downloadBtn.disabled = true;

      html2pdf()
        .set({
          margin: 0.3,
          filename: `DMS_Order_${orderId}_${safeFileName}.pdf`,
          html2canvas: { 
            scale: 2,
            useCORS: true,
            logging: false
          },
          jsPDF: { 
            unit: "in", 
            format: "a4", 
            orientation: "portrait" 
          },
        })
        .from(tempDiv)
        .save()
        .then(() => {
          document.body.removeChild(tempDiv);
          document.body.classList.remove("scroll-lock");
          if (successPopup) successPopup.style.display = "none";
          downloadBtn.textContent = originalDownloadText;
          downloadBtn.disabled = false;
          
          // Show success message
          alert("Receipt downloaded successfully! Our team will contact you soon.");
        })
        .catch(err => {
          console.error("PDF Generation Error:", err);
          document.body.removeChild(tempDiv);
          document.body.classList.remove("scroll-lock");
          downloadBtn.textContent = originalDownloadText;
          downloadBtn.disabled = false;
          alert("Error generating PDF. Please try again.");
        });
    });
  }
}

// =================== INITIALIZE ===================
document.addEventListener("DOMContentLoaded", () => {
  popupMenu();
  initOrderSystem();
});

function confirmOrderPdfAddCart() {
  const orderForm = document.getElementById("orderForm");
  const popupMenu = document.getElementById("popupMenu");
  const orderBtn = document.querySelector(".order-btn-process .order");

  if (!orderForm || !orderBtn || !popupMenu) return;

  let isSubmitting = false;

  // ===== Show Order Form Popup on Order button click =====
  orderBtn.addEventListener("click", () => {
    const formPopup = orderForm.closest(".popup-menu-confirm");
    if (formPopup) {
      formPopup.style.display = "flex";
      document.body.classList.add("scroll-lock");
    }
  });

  // ===== Handle form submission =====
  if (!orderForm.dataset.bound) {
    orderForm.dataset.bound = true;

    orderForm.addEventListener("submit", function (e) {
      e.preventDefault();
      if (isSubmitting) return;
      isSubmitting = true;

      const name = orderForm.querySelector("[name='name']").value.trim();
      const phone = orderForm.querySelector("[name='phone']").value.trim();
      const nic = orderForm.querySelector("[name='nic']").value.trim();
      const address = orderForm.querySelector("[name='address']").value.trim();

      if (!name || !phone || !nic || !address) {
        alert("Please fill all fields.");
        isSubmitting = false;
        return;
      }

      // Collect cart items
      const cartItems = [];
      document.querySelectorAll(".add-cart-item").forEach((item) => {
        const productId =
          item.dataset.productId ||
          item.querySelector(".remove-btn")?.dataset.cartId;
        const qty = parseInt(item.querySelector(".qtyInput")?.value) || 1;
        cartItems.push({ product_id: productId, quantity: qty });
      });

      if (cartItems.length === 0) {
        alert("Cart is empty!");
        isSubmitting = false;
        return;
      }

      // Prepare form data for AJAX
      const formData = new FormData();
      formData.append("submit_order", "1");
      formData.append("name", name);
      formData.append("phone", phone);
      formData.append("nic", nic);
      formData.append("address", address);
      formData.append("cart_items", JSON.stringify(cartItems));

      // ---- Add file inputs ----
      const nicFileInput = orderForm.querySelector("[name='nic_file']");
      const billFileInput = orderForm.querySelector("[name='bill_file']");

      if (nicFileInput && nicFileInput.files[0]) {
        formData.append("nic_file", nicFileInput.files[0]);
      }
      if (billFileInput && billFileInput.files[0]) {
        formData.append("bill_file", billFileInput.files[0]);
      }

      // Show loading state
      const submitBtn = orderForm.querySelector('.order-Deatils-submit');
      const originalText = submitBtn.textContent;
      submitBtn.textContent = "Processing...";
      submitBtn.disabled = true;

      // Send AJAX POST request to PHP
      fetch("addCart.php", {
        method: "POST",
        body: formData,
      })
        .then((res) => res.json())
        .then((data) => {
          isSubmitting = false;
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;

          alert(data.message); // Show PHP response message

          if (data.status === "success") {
            // Fill PDF popup details
            const orderDetailsDiv = popupMenu.querySelector(".order-details");
            let totalPrice = 0;
            let htmlItems = "";

            document.querySelectorAll(".add-cart-item").forEach((item) => {
              // Updated selectors for product name and code
              const productName =
                item.querySelector(
                  ".add-cart-details .name-type:nth-of-type(2) h3"
                )?.textContent || "Unnamed Product";

              const productCode =
                item.querySelector(
                  ".add-cart-details .name-type:nth-of-type(1) span"
                )?.textContent || "";

              const qty = parseInt(item.querySelector(".qtyInput")?.value) || 1;
              const price =
                parseFloat(item.dataset.discountPrice || item.dataset.price) ||
                0;

              totalPrice += price * qty;

              htmlItems += `
                <p><strong>Product:</strong> ${productName}</p>
                <p><strong>Code:</strong> ${productCode}</p>
                <p><strong>Quantity:</strong> ${qty}</p>
                <p><strong>Price:</strong> RS ${price.toFixed(2)}</p>
                <hr>
              `;
            });

            orderDetailsDiv.innerHTML = `
              <p><strong>Customer Name:</strong> ${name}</p>
              <p><strong>Phone Number:</strong> ${phone}</p>
              <p><strong>Address:</strong> ${address}</p>
              <hr>
              ${htmlItems}
              <p><strong>Total Amount:</strong> RS ${totalPrice.toFixed(2)}</p>
            `;

            // Close form popup
            const formPopup = orderForm.closest(".popup-menu-confirm");
            if (formPopup) formPopup.style.display = "none";

            // Show PDF popup
            popupMenu.style.display = "flex";
            document.body.classList.add("scroll-lock");
          }
        })
        .catch((err) => {
          console.error("Fetch Error:", err);
          isSubmitting = false;
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;
          alert("Something went wrong while processing your order!");
        });
    });
  }

  // ===== PDF Download & Clear Cart =====
  const downloadBtn = popupMenu.querySelector(".download-letter");
  if (downloadBtn && !downloadBtn.dataset.bound) {
    downloadBtn.dataset.bound = true;

    downloadBtn.addEventListener("click", function () {
      const orderDetails = popupMenu.querySelector(".order-details").innerHTML;
      const today = new Date();
      const formattedDate = `${today.getDate().toString().padStart(2, "0")}-${(
        today.getMonth() + 1
      )
        .toString()
        .padStart(2, "0")}-${today.getFullYear()}`;

      const pdfHTML = `
    <div style="padding:20px;font-family:Arial,sans-serif;background:white;width:600px;border:1px solid black;">
      <h2 style="margin-bottom:8px;">Thank You for Choosing D Mega Store!</h2>
      <div>${orderDetails}</div>
      <p>Date : ${formattedDate}</p>
      <p>Our team will contact you shortly to confirm your order.</p>
      <h1 style="text-align:center;margin-top:15px;">
        <strong style="color:red;">D</strong> Mega <strong style="color:red;">Store</strong>
      </h1>
    </div>
  `;

      const tempDiv = document.createElement("div");
      tempDiv.innerHTML = pdfHTML;
      document.body.appendChild(tempDiv);
      document.body.classList.add("scroll-lock");

      const firstProduct =
        document.querySelector(
          ".add-cart-item .add-cart-details h3:nth-child(2)"
        )?.textContent || "All_Products";
      const safeFileName = firstProduct.replace(/\s+/g, "_");

      html2pdf()
        .set({
          margin: 0.5,
          filename: `${safeFileName}_receipt.pdf`,
          html2canvas: { scale: 2 },
          jsPDF: { unit: "in", format: "a4", orientation: "portrait" },
        })
        .from(tempDiv)
        .save()
        .then(() => {
          document.body.removeChild(tempDiv);
          document.body.classList.remove("scroll-lock");
          popupMenu.style.display = "none";

          // Clear cart visually after PDF download
          document
            .querySelectorAll(".add-cart-item")
            .forEach((item) => item.remove());
          document
            .querySelectorAll("#cart-count")
            .forEach((el) => (el.textContent = "0"));

          // Clear price fields
          document
            .querySelectorAll(".price-content span")
            .forEach((span) => (span.textContent = "0"));

          // Show "No Cart Found" message
          const cartContainer = document.querySelector("#cart-items");
          if (cartContainer) {
            cartContainer.innerHTML =
              "<p style='text-align:center;'>No Cart Found</p>";
          }
        });
    });
  }
}

function tabledetailsPdfGenarate() {
  const specPdfBtn = document.getElementById("specification-pdf");
  if (specPdfBtn) {
    specPdfBtn.addEventListener("click", function () {
      const element = document.querySelector(
        ".products-specfication-table-div"
      );

      // Show element in case it's hidden
      element.style.display = "block";

      // Remove AOS attributes from element and children
      element.removeAttribute("data-aos");
      element.removeAttribute("data-aos-duration");
      element.removeAttribute("data-aos-delay");

      element.querySelectorAll("[data-aos]").forEach((el) => {
        el.removeAttribute("data-aos");
        el.removeAttribute("data-aos-duration");
        el.removeAttribute("data-aos-delay");
      });

      // Scroll to top
      window.scrollTo(0, 0);

      // Create a wrapper div with heading + table
      let wrapper = document.createElement("div");
      wrapper.style.padding = "20px";
      wrapper.style.fontFamily = "Arial, sans-serif";

      // Heading
      let heading = document.createElement("h2");
      heading.innerHTML =
        "<span style='color: red;'>D</span> <span style='color: black;'>Mega</span> <span style='color: red;'>Store</span> Product Details";
      heading.style.textAlign = "center";
      heading.style.marginBottom = "20px";

      wrapper.appendChild(heading);
      wrapper.appendChild(element.cloneNode(true)); // clone table

      // Generate PDF
      setTimeout(() => {
        html2pdf()
          .set({
            margin: 0.5,
            filename: "Product-Specification.pdf",
            html2canvas: { scale: 2, useCORS: true },
            jsPDF: { unit: "in", format: "a4", orientation: "portrait" },
          })
          .from(wrapper)
          .save();
      }, 100);
    });
  }
}

// Export functions for global use
if (typeof window !== 'undefined') {
  window.popupMenu = popupMenu;
  window.initOrderSystem = initOrderSystem;
  window.confirmOrderPdfAddCart = confirmOrderPdfAddCart;
  window.tabledetailsPdfGenarate = tabledetailsPdfGenarate;
}