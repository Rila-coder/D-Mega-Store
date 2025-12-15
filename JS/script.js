let bar = document.querySelector(".fa-bars");
let closei = document.querySelector(".fa-rectangle-xmark");
let sign_up_link = document.querySelector(".sign-up-link");
let ul = document.querySelector(".ul-tag");

bar.addEventListener("click", function () {
  ul.style.display = "block";
  bar.style.display = "none";
  closei.style.display = "block";
  sign_up_link.style.display = "none";
});
closei.addEventListener("click", function () {
  ul.style.display = "none";
  bar.style.display = "block";
  closei.style.display = "none";
  sign_up_link.removeAttribute("style");
});

window.addEventListener("resize", function () {
  if (window.innerWidth > 626) {
    ul.removeAttribute("style");
    bar.removeAttribute("style");
    closei.removeAttribute("style");
    sign_up_link.removeAttribute("style");
  }
});

function slider_maker() {
  let slideImages = document.querySelector(".slides");
  let sliderImages = slideImages.querySelectorAll("img");
  let next = document.querySelector(".next");
  let prev = document.querySelector(".prev");
  let dots = document.querySelectorAll(".dot");

  var counter = 0;
  let deleteInterval;

  next.addEventListener("click", sliderChange);
  function sliderChange() {
    sliderImages[counter].style.animation = "next1 0.8s ease-in forwards";

    if (counter >= sliderImages.length - 1) {
      counter = 0;
    } else {
      counter++;
    }

    sliderImages[counter].style.animation = "next2 0.8s ease-in forwards";

    indicator();
  }

  prev.addEventListener("click", sliderPrev);
  function sliderPrev() {
    sliderImages[counter].style.animation = "prev1 0.8s ease-in forwards";

    if (counter == 0) {
      counter = sliderImages.length - 1;
    } else {
      counter--;
    }

    sliderImages[counter].style.animation = "prev2 0.8s ease-in forwards";

    indicator();
  }

  function autoSlide() {
    deleteInterval = setInterval(timer, 2000);
    function timer() {
      sliderChange();
      indicator();
    }
  }
  autoSlide();

  let container = document.querySelector(".slide-container");

  container.addEventListener("mouseover", function () {
    clearInterval(deleteInterval);
  });

  container.addEventListener("mouseout", function () {
    autoSlide();
  });

  function indicator() {
    for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
    }
    dots[counter].className += " active";
  }

  dots.forEach((dot) => {
    dot.addEventListener("click", function () {
      switchImage(dot);
    });
  });

  function switchImage(currentImage) {
    currentImage.classList.add("active");
    var imageId = currentImage.getAttribute("attr");
    if (imageId > counter) {
      sliderImages[counter].style.animation = "next1 0.8s ease-in forwards";
      counter = imageId;
      sliderImages[counter].style.animation = "next2 0.8s ease-in forwards";
    } else if (imageId == counter) {
      return;
    } else {
      sliderImages[counter].style.animation = "prev1 0.8s ease-in forwards";
      counter = imageId;
      sliderImages[counter].style.animation = "prev2 0.8s ease-in forwards";
    }
    indicator();
  }
}
slider_maker();

function lightsliderOption() {
  $(document).ready(function () {
    const sliders = [
      "#autoWidth",
      "#newArrivals",
      "#appliances",
      "#furniture",
      "#brands",
      "#product-list",
    ];

    sliders.forEach((id) => {
      // Destroy existing slider if initialized
      if ($(id).hasClass("lightSlider")) {
        $(id).data("lightSlider").destroy();
      }

      // Initialize slider
      $(id).lightSlider({
        autoWidth: true,
        loop: true,
        onSliderLoad: function () {
          $(id).removeClass("cs-hidden");
        },
      });
    });
  });
}

// Call once at page load
lightsliderOption();

function aosInit() {
  AOS.init({
    once: false,
    mirror: true,
    delay: 500,
    duration: 500,
  });
}
aosInit();

// Only work below 625px
if (window.innerWidth <= 626) {
  const dropdownIcons = document.querySelectorAll(".fa-caret-down");

  dropdownIcons.forEach((icon) => {
    icon.addEventListener("click", function (e) {
      e.stopPropagation(); // Prevent bubbling

      const parentLi = icon.closest("li");
      const subMenu =
        parentLi.querySelector(".dropdown_menu") ||
        parentLi.querySelector(".dropdown_menu-1") ||
        parentLi.querySelector(".dropdown_menu-1-2");

      if (subMenu) {
        subMenu.classList.toggle("active");
      }
    });
  });
}

document.addEventListener("click", function () {
  document
    .querySelectorAll(
      ".dropdown_menu.active, .dropdown_menu-1.active, .dropdown_menu-1-2.active"
    )
    .forEach((menu) => {
      menu.classList.remove("active");
    });
});

function scrollWindow() {
  window.addEventListener("scroll", function () {
    const navbar = document.getElementById("navbar");

    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
  });
}
scrollWindow();


function products_filter() {
  const mainDiv = document.querySelector(".main-product-list-all");

  // ===== Filter change function =====
  function filterChange() {
    const selectedMain =
      document.querySelector(".main-category input[type='checkbox']:checked")
        ?.value || "";
    const selectedSub =
      document.querySelector(".sub-names input[type='checkbox']:checked")
        ?.value || "";
    const selectedBrand =
      document.querySelector(".list-items-brand input[type='checkbox']:checked")
        ?.value || "";

    fetch(
      `products.php?page=1&category=${selectedMain}&sub=${selectedSub}&brand=${selectedBrand}`
    )
      .then((response) => response.text())
      .then((data) => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(data, "text/html");
        const newContent = doc.querySelector(
          ".main-product-list-all"
        ).innerHTML;
        mainDiv.innerHTML = newContent;

        // Reinitialize sliders & AOS after AJAX
        aosInit();
        lightsliderOption();

        // Update URL without reload
        history.pushState(
          null,
          "",
          `?category=${selectedMain}&sub=${selectedSub}&brand=${selectedBrand}`
        );

        window.scrollTo({
          top: mainDiv.offsetTop,
          behavior: "smooth",
        });
      })
      .catch((error) => console.error("Error:", error));
  }

  // ===== Event Delegation =====
  document.body.addEventListener("click", (e) => {
    // Toggle main category header (not checkbox)
    if (e.target.closest(".main-category") && e.target.tagName !== "INPUT") {
      const mainCatContainer = e.target.closest(".main-category").parentElement;
      mainCatContainer.classList.toggle("active");
    }
  });

  document.body.addEventListener("change", (e) => {
    // ===== Main category checkbox =====
    if (e.target.matches(".main-category input[type='checkbox']")) {
      const mainCheck = e.target;
      const mainCatContainer =
        mainCheck.closest(".main-category").parentElement;
      const subContainer = mainCatContainer.querySelector(".categrory-list");

      if (mainCheck.checked) {
        // Uncheck other main categories
        document
          .querySelectorAll(".main-category input[type='checkbox']")
          .forEach((other) => {
            if (other !== mainCheck) {
              other.checked = false;
              const otherSub = other
                .closest(".main-category")
                .parentElement.querySelector(".categrory-list");
              if (otherSub) otherSub.classList.remove("active");
            }
          });

        // Show subcategory list for selected main
        if (subContainer) subContainer.classList.add("active");

        // Uncheck all subcategories globally
        document
          .querySelectorAll(".sub-names input[type='checkbox']")
          .forEach((sub) => (sub.checked = false));
      } else {
        if (subContainer) subContainer.classList.remove("active");
      }

      filterChange();
    }

    // ===== Subcategory checkbox =====
    if (e.target.matches(".sub-names input[type='checkbox']")) {
      const subCheck = e.target;

      if (subCheck.checked) {
        // Uncheck all other subcategories (globally)
        document
          .querySelectorAll(".sub-names input[type='checkbox']")
          .forEach((other) => {
            if (other !== subCheck) other.checked = false;
          });

        // Ensure parent main category is active
        document.querySelectorAll(".categrory-list").forEach((list) => {
          if (list.contains(subCheck)) list.classList.add("active");
          else list.classList.remove("active");
        });
      }

      filterChange();
    }

    // ===== Brand checkbox =====
    if (e.target.matches(".list-items-brand input[type='checkbox']")) {
      const box = e.target;
      if (box.checked) {
        document
          .querySelectorAll(".list-items-brand input[type='checkbox']")
          .forEach((other) => {
            if (other !== box) other.checked = false;
          });
      }

      filterChange();
    }
  });
}

// Initial call
document.addEventListener("DOMContentLoaded", () => {
  products_filter();
});

function filter_appear() {
  const filterButton = document.getElementById("filter-button");
  const filteredContent = document.querySelector(".filtered-content");
  const filterIcon = filterButton?.querySelector(".bi-chevron-down");

  function toggleFilterMobile() {
    if (!filteredContent || !filterIcon) return;

    if (filteredContent.style.display === "flex") {
      filteredContent.style.display = "none";
      filterIcon.classList.replace("bi-chevron-up", "bi-chevron-down");
    } else {
      filteredContent.style.display = "flex";
      filterIcon.classList.replace("bi-chevron-down", "bi-chevron-up");
    }
  }

  // Click toggle
  if (filterButton) {
    filterButton.addEventListener("click", () => {
      if (window.innerWidth <= 628) {
        toggleFilterMobile();
      }
    });
  }

  // **Remove hiding on checkbox click** (or make optional)
  document
    .querySelectorAll(".filtered-content input[type='checkbox']")
    .forEach((checkbox) => {
      checkbox.addEventListener("change", () => {
        // Optional: comment out to prevent hiding immediately
        // filteredContent.style.display = "none";
        // filterIcon.classList.replace("bi-chevron-up", "bi-chevron-down");
      });
    });

  // Responsive handling
  window.addEventListener("resize", () => {
    if (window.innerWidth > 628) {
      filteredContent.style.display = "flex";
    } else {
      filteredContent.style.display = "none";
    }
  });
}
filter_appear();

// Pagination AJAX
function pagination() {
  const mainDiv = document.querySelector(".main-product-list-all");

  document.addEventListener("click", function (e) {
    const link = e.target.closest(".pagination-link");
    if (link) {
      e.preventDefault();
      const page = link.dataset.page;

      // Get selected filters
      const selectedMain =
        document.querySelector(".main-category input[type='checkbox']:checked")
          ?.value || "";
      const selectedSub =
        document.querySelector(".sub-names input[type='checkbox']:checked")
          ?.value || "";
      const selectedBrand =
        document.querySelector(
          ".list-items-brand input[type='checkbox']:checked"
        )?.value || "";

      fetch(
        `products.php?page=${page}&category=${selectedMain}&sub=${selectedSub}&brand=${selectedBrand}`
      )
        .then((response) => response.text())
        .then((data) => {
          const parser = new DOMParser();
          const doc = parser.parseFromString(data, "text/html");
          const newContent = doc.querySelector(
            ".main-product-list-all"
          ).innerHTML;
          mainDiv.innerHTML = newContent;

          // Re-initialize JS functions
          products_filter();
          aosInit();

          // Update URL
          history.pushState(
            null,
            "",
            `?page=${page}&category=${selectedMain}&sub=${selectedSub}&brand=${selectedBrand}`
          );

          window.scrollTo({
            top: mainDiv.offsetTop,
            behavior: "smooth",
          });
        })
        .catch((error) => console.error("Error:", error));
    }
  });
}

// Initialize everything on DOM load
document.addEventListener("DOMContentLoaded", function () {
  products_filter();
  pagination();
  lightsliderOption(); // If you have a slider
});

function indexPagination() {
  const container = document.getElementById("exclusive-container");
  if (!container) return;

  // Remove any previous event listener to prevent duplicates
  container.replaceWith(container.cloneNode(true));
  const newContainer = document.getElementById("exclusive-container");

  // Event delegation for pagination links
  newContainer.addEventListener("click", (e) => {
    const link = e.target.closest(".pagination a");
    if (!link) return; // Only target pagination links
    e.preventDefault(); // Prevent page reload

    const url = link.getAttribute("href");

    fetch(url)
      .then((res) => res.text())
      .then((data) => {
        // Parse returned HTML
        const parser = new DOMParser();
        const doc = parser.parseFromString(data, "text/html");

        // Get new product items
        const newItems = doc.querySelector(".exculusive-products-items").innerHTML;
        newContainer.querySelector(".exculusive-products-items").innerHTML = newItems;

        // Update pagination
        const newPagination = doc.querySelector(".pagination").innerHTML;
        newContainer.querySelector(".pagination").innerHTML = newPagination;

        // Optional: re-initialize any JS plugins for the new items
        aosInit(); // If you are using AOS
      })
      .catch((err) => console.error("AJAX Pagination Error:", err));
  });
}

// Call the function on DOM load
document.addEventListener("DOMContentLoaded", () => {
  indexPagination();
});


function autoVerticalSlider() {
  const container = document.querySelector(".site-bar-products-list");
  const inner = container.querySelector(".site-bar-products-list-inner");

  if (!container || !inner) return;

  // Clone inner for seamless scroll
  const clone = inner.cloneNode(true);
  container.appendChild(clone);

  let offset = 0;
  const speed = 0.5; // pixels per frame
  let rafId;

  function step() {
    offset += speed;

    // When offset reaches original height, reset
    if (offset >= inner.scrollHeight) {
      offset = 0;
    }

    inner.style.transform = `translateY(-${offset}px)`;
    clone.style.transform = `translateY(-${offset}px)`;

    rafId = requestAnimationFrame(step);
  }

  function stopScrolling() {
    cancelAnimationFrame(rafId);
  }

  function startScrolling() {
    rafId = requestAnimationFrame(step);
  }

  container.addEventListener("mouseenter", stopScrolling);
  container.addEventListener("mouseleave", startScrolling);

  startScrolling();
}

document.addEventListener("DOMContentLoaded", autoVerticalSlider);



//When Scroll Vedio Off Function
function vedioScrollAutoOf() {
  const video = document.getElementById("myVideo");
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          video.play();
        } else {
          video.pause();
        }
      });
    },
    { threshold: 0.5 }
  );
  observer.observe(video);
}

//Team Member Slider
function teamMSlider() {
  const swiper = new Swiper(".swiper", {
    slidesPerView: 3,
    spaceBetween: 50,
    loop: true,
    loopAdditionalSlides: 3,
    speed: 600,
    centeredSlides: true, // ✅ Add this line
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      0: {
        slidesPerView: 1,
        centeredSlides: false,
      },
      626: {
        slidesPerView: 2,
        centeredSlides: false,
      },
      768: {
        slidesPerView: 3,
        centeredSlides: true,
      },
      1024: {
        slidesPerView: 4,
        centeredSlides: false,
      },
    },
  });
}

function searchFilterWindow() {
  document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search-filter");
    const resultsDiv = document.getElementById("search-results"); // inner container
    const serachProductList = document.querySelector(".serach-product-list");

    // Typing event
    searchInput.addEventListener("input", function () {
      const query = searchInput.value.trim();

      if (query.length > 0) {
        fetch("PHP/search.php?q=" + encodeURIComponent(query))
          .then((response) => response.text())
          .then((data) => {
            resultsDiv.innerHTML = data; // <-- only replace results
            serachProductList.classList.add("show"); // show dropdown
          })
          .catch((error) => console.error("Error:", error));
      } else {
        resultsDiv.innerHTML = ""; // clear results
        serachProductList.classList.remove("show"); // hide dropdown
      }
    });

    // Show dropdown on focus if input has value
    searchInput.addEventListener("focus", () => {
      if (searchInput.value.trim().length > 0) {
        serachProductList.classList.add("show");
      }
    });

    // Hide dropdown if clicking outside
    document.addEventListener("click", (e) => {
      if (!serachProductList.contains(e.target) && e.target !== searchInput) {
        serachProductList.classList.remove("show");
      }
    });
  });
}

function register() {
  let registerLink = document.getElementById("register-link");
  let registerForm = document.querySelector(".register-form");
  let loginForm = document.querySelector(".login-form");
  let alreadyAccount = document.querySelectorAll("#already-account");
  let forgetPassword = document.getElementById("forgetPassword");
  let forgetForm = document.querySelector(".forget-form");

  registerLink.addEventListener("click", function () {
    registerForm.style.display = "block";
    loginForm.style.display = "none";
  });

  alreadyAccount.forEach((currAlAcc) => {
    currAlAcc.addEventListener("click", function () {
      registerForm.style.display = "none";
      loginForm.style.display = "flex";
      loginForm.style.display = "black";
      loginForm.style.flexDirection = "column";
      forgetForm.style.display = "none";
    });
  });

  forgetPassword.addEventListener("click", function () {
    forgetForm.style.display = "block";
    loginForm.style.display = "none";
  });
}

function adddeleteCart() {

    // ---- Add to Cart ----
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
        button.addEventListener('click', function() {
            let productId = this.dataset.productId;

            fetch('addCart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}`
            })
            .then(res => res.text())
            .then(data => {
                alert(data); // Show success or error message
            })
            .catch(err => console.error(err));
        });
    });

    // ---- Remove from Cart ----
    document.querySelectorAll('.remove-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            let cart_id = this.dataset.cartId;
            let parentItem = this.closest('.add-cart-item'); // remove div visually

            fetch('addCart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `cart_id=${cart_id}`
            })
            .then(res => res.text())
            .then(data => {
                alert(data); // Show remove message
                if (parentItem) parentItem.remove(); // Remove item visually
            })
            .catch(err => console.error(err));
        });
    });

}

// Call the function to activate Add & Remove buttons
document.addEventListener('DOMContentLoaded', function() {
    adddeleteCart();
});


function updateCartCount() {
    fetch('addCart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'get_cart_count=1'
    })
    .then(res => res.text())
    .then(count => {
        // Update all cart-count elements (if multiple exist in page)
        document.querySelectorAll('#cart-count').forEach(el => {
            el.textContent = count;
        });
    })
    .catch(err => console.error('Cart count update failed:', err));
}

// Run when page loads
document.addEventListener('DOMContentLoaded', updateCartCount);




function inputIncDec() {
    const updateTotals = () => {
        let totalPrice = 0;
        let totalDiscount = 0;

        document.querySelectorAll('.add-cart-item').forEach(item => {
            const qty = parseInt(item.querySelector('.qtyInput').value);
            const price = parseFloat(item.dataset.price);
            const discountPrice = parseFloat(item.dataset.discountPrice);

            totalPrice += price * qty;
            totalDiscount += (price - discountPrice) * qty;
        });

        const finalTotal = totalPrice - totalDiscount;

        // Update the order summary div
        const priceSpans = document.querySelectorAll('.add-order-proccess-div .price-content span');
        priceSpans[0].textContent = totalPrice.toFixed(2);
        priceSpans[1].textContent = totalDiscount.toFixed(2);
        priceSpans[2].textContent = (totalPrice - totalDiscount).toFixed(2);
    };

    document.querySelectorAll(".quantity-wrapper").forEach((wrapper) => {
        const decBtn = wrapper.querySelector(".decBtn");
        const incBtn = wrapper.querySelector(".incBtn");
        const qtyInput = wrapper.querySelector(".qtyInput");

        incBtn.addEventListener("click", () => {
            qtyInput.value = parseInt(qtyInput.value) + 1;
            updateTotals();
        });

        decBtn.addEventListener("click", () => {
            if (parseInt(qtyInput.value) > parseInt(qtyInput.min)) {
                qtyInput.value = parseInt(qtyInput.value) - 1;
                updateTotals();
            }
        });

        // Update totals if user types manually
        qtyInput.addEventListener("input", () => {
            if (parseInt(qtyInput.value) < parseInt(qtyInput.min)) qtyInput.value = qtyInput.min;
            updateTotals();
        });
    });

    // Initial totals calculation
    updateTotals();
}
inputIncDec();


function productDetailspage() {
  let productNameLsit = document.querySelectorAll(".product-name-lsit");
  productNameLsit.forEach((proOneDet) => {
    proOneDet.addEventListener("click", function () {
      window.location.href = "ProductDetails.html";
      console.log("Rila");
    });
  });
}
productDetailspage();

function mainImageSelect() {
  let subPhotoOne = document.querySelectorAll(".sub-photo-one img");
  let mainPhoto = document.querySelector(".main-photo img");
  subPhotoOne.forEach((subImgItem) => {
    subImgItem.addEventListener("click", function () {
      mainPhoto.src = subImgItem.src;
    });
  });
}
mainImageSelect();

function sortProducts(type) {
  let container = document.querySelector(".product-list-divs");
  let items = Array.from(container.querySelectorAll(".data-asos"));
  let sorted = [...items];

  if (type === "priceLowHigh") {
    sorted.sort((a, b) => {
      let priceA = parseInt(
        a.querySelector(".product-price-list span").innerText
      );
      let priceB = parseInt(
        b.querySelector(".product-price-list span").innerText
      );
      return priceA - priceB;
    });
  }

  if (type === "priceHighLow") {
    sorted.sort((a, b) => {
      let priceA = parseInt(
        a.querySelector(".product-price-list span").innerText
      );
      let priceB = parseInt(
        b.querySelector(".product-price-list span").innerText
      );
      return priceB - priceA;
    });
  }

  if (type === "az") {
    sorted.sort((a, b) => {
      let nameA = a.querySelector(".product-name-lsit").innerText.toLowerCase();
      let nameB = b.querySelector(".product-name-lsit").innerText.toLowerCase();
      return nameA.localeCompare(nameB);
    });
  }

  if (type === "za") {
    sorted.sort((a, b) => {
      let nameA = a.querySelector(".product-name-lsit").innerText.toLowerCase();
      let nameB = b.querySelector(".product-name-lsit").innerText.toLowerCase();
      return nameB.localeCompare(nameA);
    });
  }

  container.innerHTML = "";
  sorted.forEach((el) => container.appendChild(el));
}

sortProducts(type);

function adminLocation() {
  let faUserTie = document.querySelectorAll(".fa-user-tie");
  faUserTie.forEach((cfut) => {
    cfut.addEventListener("click", function () {
      window.location.href = "dashboard.html";
    });
  });
}
adminLocation();

function saleBannerAds() {
  setTimeout(function () {
    let saleBannerDiv = document.querySelector(".sale-advertisment-banner");
    saleBannerDiv.style.display = "flex";
    document.body.classList.add("no-scroll");
  }, 2000);

  let closeBannerImgI = document.querySelector(".close-banner-img i");
  closeBannerImgI.addEventListener("click", function () {
    let saleBannerDiv = document.querySelector(".sale-advertisment-banner");
    saleBannerDiv.style.display = "none";
    document.body.classList.remove("no-scroll");
  });
}

saleBannerAds();

