const toggleBtn = document.querySelector(".dropdown-toggle");
const mobileMenu = document.getElementById("mobile-dropdown");

toggleBtn.addEventListener("click", () => {
  mobileMenu.style.display = 
    mobileMenu.style.display === "flex" ? "none" : "flex";
});

    function addToCart(name, price, qty, image) {
      qty = parseInt(qty);
      if (isNaN(qty) || qty <= 0) {
        alert("Please enter a valid quantity");
        return;
      }

      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      let existing = cart.find(item => item.image === image);

      if (existing) {
        existing.qty += qty;
      } else {
        cart.push({ name, price, qty, image });
      }

      localStorage.setItem("cart", JSON.stringify(cart));
      alert(name + " added to cart!");
    }
