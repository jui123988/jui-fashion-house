// ===============================
// JUI FASHION HOUSE JAVASCRIPT
// ===============================


// 1. SELECT ELEMENTS

const products = document.querySelectorAll(".product-card");
const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");
const priceFilter = document.getElementById("priceFilter");
const noProducts = document.getElementById("noProducts");

let cart = [];
let wishlist = [];


// 2. SEARCH + CATEGORY + PRICE FILTER

function filterProducts() {

    const searchValue = searchInput.value.toLowerCase().trim();
    const categoryValue = categoryFilter.value;
    const priceValue = priceFilter.value;

    let found = 0;

    products.forEach(function(product) {

        const name = product.dataset.name.toLowerCase();
        const category = product.dataset.category;
        const price = Number(product.dataset.price);

        const searchMatch = name.includes(searchValue);

        const categoryMatch =
            categoryValue === "all" || category === categoryValue;

        const priceMatch =
            priceValue === "all" || price <= Number(priceValue);

        if (searchMatch && categoryMatch && priceMatch) {
            product.closest(".product-item").style.display = "";
            found++;
        } else {
            product.closest(".product-item").style.display = "none";
        }

    });

    noProducts.style.display = found === 0 ? "block" : "none";
}

searchInput.addEventListener("input", filterProducts);
categoryFilter.addEventListener("change", filterProducts);
priceFilter.addEventListener("change", filterProducts);


// 3. ADD TO CART

const cartCount = document.getElementById("cartCount");
const cartItems = document.getElementById("cartItems");
const cartTotal = document.getElementById("cartTotal");

products.forEach(function(product) {

    const button = product.querySelector(".cart-btn");

    button.addEventListener("click", function() {

        const name = product.querySelector("h5").innerText;
        const price = Number(product.dataset.price);

        cart.push({
            name: name,
            price: price
        });

        updateCart();

        alert(name + " Added to Cart!");

    });

});

function updateCart() {

    cartCount.innerText = cart.length;
    cartItems.innerHTML = "";

    let total = 0;

    cart.forEach(function(item, index) {

        total += item.price;

        const li = document.createElement("li");
        li.className = "list-group-item d-flex justify-content-between";

        li.innerHTML = `
            ${item.name} - ৳${item.price}
            <button class="btn btn-sm btn-danger remove-cart" data-index="${index}">
                Remove
            </button>
        `;

        cartItems.appendChild(li);

    });

    cartTotal.innerText = total;

}

cartItems.addEventListener("click", function(event) {

    if (event.target.classList.contains("remove-cart")) {

        const index = Number(event.target.dataset.index);

        cart.splice(index, 1);

        updateCart();

    }

});

document.getElementById("clearCartBtn").addEventListener("click", function() {

    cart = [];
    updateCart();

});


// 4. WISHLIST

const wishlistCount = document.getElementById("wishlistCount");
const wishlistItems = document.getElementById("wishlistItems");

products.forEach(function(product) {

    const button = product.querySelector(".wishlist-btn");

    button.addEventListener("click", function() {

        const name = product.querySelector("h5").innerText;
        const price = Number(product.dataset.price);

        const existingIndex = wishlist.findIndex(function(item) {
            return item.name === name;
        });

        if (existingIndex === -1) {

            wishlist.push({
                name: name,
                price: price
            });

            button.classList.add("wishlist-active");
            button.innerText = "♥ Added";

        } else {

            wishlist.splice(existingIndex, 1);

            button.classList.remove("wishlist-active");
            button.innerText = "♡ Wishlist";

        }

        updateWishlist();

    });

});

function updateWishlist() {

    wishlistCount.innerText = wishlist.length;
    wishlistItems.innerHTML = "";

    wishlist.forEach(function(item) {

        const li = document.createElement("li");
        li.className = "list-group-item";

        li.innerText = item.name + " - ৳" + item.price;

        wishlistItems.appendChild(li);

    });

}


// 5. PRODUCT DETAILS

products.forEach(function(product) {

    const button = product.querySelector(".details-btn");

    button.addEventListener("click", function() {

        const name = product.querySelector("h5").innerText;
        const price = product.dataset.price;
        const image = product.querySelector("img").src;

        document.getElementById("detailsTitle").innerText = name;
        document.getElementById("detailsPrice").innerText = "Price: ৳" + price;
        document.getElementById("detailsImage").src = image;

        const detailsModal = new bootstrap.Modal(
            document.getElementById("detailsModal")
        );

        detailsModal.show();

    });

});

// 6. CONTACT FORM VALIDATION

const contactForm = document.getElementById("contactForm");

contactForm.addEventListener("submit", function(event) {

    const name = document.getElementById("customerName").value.trim();
    const email = document.getElementById("customerEmail").value.trim();
    const message = document.getElementById("customerMessage").value.trim();

    if (name === "" || email === "" || message === "") {
        event.preventDefault();
        alert("Please fill in all fields!");
        return;
    }

});

// 7. BACK TO TOP

const backToTop = document.getElementById("backToTop");

window.addEventListener("scroll", function() {

    if (window.scrollY > 300) {
        backToTop.style.display = "block";
    } else {
        backToTop.style.display = "none";
    }

});

backToTop.addEventListener("click", function() {

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });

});

// CHECKOUT BUTTON

const checkoutBtn = document.getElementById("checkoutBtn");

checkoutBtn.addEventListener("click", function() {

    if (cart.length === 0) {
        alert("Your Cart is Empty!");
        return;
    }

    localStorage.setItem("checkoutCart", JSON.stringify(cart));

    window.location.href = "../Backend/checkout.php";

});