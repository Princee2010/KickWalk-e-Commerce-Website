// -------------------------
// CART FUNCTIONALITY
// -------------------------
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Update cart count in header
function updateCartCount() {
    const cartCount = document.querySelector("#cart-count");
    if (cartCount) {
        cartCount.textContent = cart.length;
    }
}

// Add product to cart
function addToCart(productId, productName, productPrice, productImage) {
    const item = { id: productId, name: productName, price: productPrice, image: productImage };
    cart.push(item);
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartCount();
    alert(`${productName} added to cart!`);
}

// Attach add-to-cart event to all buttons
document.querySelectorAll(".add-to-cart").forEach(button => {
    button.addEventListener("click", () => {
        const card = button.closest(".product-card");
        const id = card.getAttribute("data-id");
        const name = card.querySelector("h3").textContent;
        const price = card.querySelector(".price").textContent;
        const image = card.querySelector("img").src;
        addToCart(id, name, price, image);
    });
});

updateCartCount();

// -------------------------
// SCROLL FADE-IN ANIMATION
// -------------------------
function fadeInOnScroll() {
    document.querySelectorAll(".fade-in").forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
            el.classList.add("visible");
        }
    });
}

window.addEventListener("scroll", fadeInOnScroll);
fadeInOnScroll();

// -------------------------
// IMAGE HOVER SWAP
// -------------------------
document.querySelectorAll(".product-card img[data-alt]").forEach(img => {
    const original = img.src;
    const altImage = img.getAttribute("data-alt");

    img.addEventListener("mouseenter", () => {
        img.src = altImage;
    });
    img.addEventListener("mouseleave", () => {
        img.src = original;
    });
});

// -------------------------
// SALE COUNTDOWN TIMER
// -------------------------
function startCountdown(endDate) {
    const countdownEl = document.querySelector("#countdown");
    if (!countdownEl) return;

    function updateTimer() {
        const now = new Date().getTime();
        const distance = endDate - now;

        if (distance < 0) {
            countdownEl.textContent = "Sale Ended";
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const mins = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const secs = Math.floor((distance % (1000 * 60)) / 1000);

        countdownEl.textContent = `${days}d ${hours}h ${mins}m ${secs}s`;
    }

    updateTimer();
    setInterval(updateTimer, 1000);
}

// Example: Sale ends in 5 days
startCountdown(new Date().getTime() + 5 * 24 * 60 * 60 * 1000);
