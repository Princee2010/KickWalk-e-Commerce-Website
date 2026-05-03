<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>KickWalk - Shoe Collection</title>
    <link rel="stylesheet" href="KickWalk.css" />
    <link rel="stylesheet" href="header.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        /* Container for all products */
.products {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  padding: 30px;
  background: #f8f9fa;
}

/* Individual card */
.card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  text-align: center;
  padding: 20px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
}

/* Product image */
.card img {
  max-width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 10px;
  margin-bottom: 15px;
}

/* Product title */
.card h3 {
  font-size: 18px;
  margin: 10px 0;
  color: #333;
  font-weight: 600;
}

/* Price */
.card p {
  font-size: 16px;
  color: #e63946;
  font-weight: bold;
  margin-bottom: 10px;
}

/* Quantity input */
.card input[type="number"] {
  width: 70px;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
  margin-bottom: 12px;
  text-align: center;
}

/* Add to Cart button */
.card button {
  background: #000000;
  color: white;
  border: none;
  padding: 10px 14px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 14px;
  transition: background 0.3s ease;
}

.card button:hover {
  background: #383939;
}

.welcome-message {
  font-size: 1.2rem;            /* scalable font */
  font-weight: bold;
  color: #333;
  text-align: center;
  margin: 20px auto;
  padding: 12px 25px;
  background: #f9f9f9;
  border: 2px solid #ff6600;
  border-radius: 10px;
  display: inline-block;        /* shrink to text width */
  box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
  justify-content: center;


}

.welcome-message span {
  color: #ff6600;               /* highlight username */
}

/* Center the container */
.welcome-container {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
}

/* Responsive font size for smaller screens */
@media (max-width: 600px) {
  .welcome-message {
    font-size: 1rem;
    padding: 10px 15px;
  }
}
</style>
    
</head>

<body>
  <?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
    <header>
        <nav class="navbar" aria-label="Main">
            <!-- Logo and Brand -->
            <div class="logo-section">
                <a href="index.php" class="logo-link" aria-label="KickWalk Home" target="content-frame">
                    <img src="https://img.freepik.com/premium-vector/swoosh-letter-kw-logo-design-business-company-identity-water-wave-kw-logo-with-modern-trendy_754537-783.jpg"
                        alt="KickWalk Company Logo" class="logo">
                </a>
                <span class="brand">KickWalk</span>
            </div>

            <!-- Navigation Links -->
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php" target="content-frame" aria-current="page">Home</a></li>
                <li class="dropdown-parent">
                    <a href="#" target="content-frame" aria-haspopup="true" aria-expanded="false">
                        Product <i class="fas fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="men_shoes.html" target="content-frame">Men's Shoes</a></li>
                        <li><a href="women_shoes.html" target="content-frame">Women's Shoes</a></li>
                        <li><a href="kid_shoes.html" target="content-frame">Kid's Shoes</a></li>
                        <li><a href="sports_shoes.html" target="content-frame">Sports Shoes</a></li>
                    </ul>
                </li>
                <li><a href="About.html" target="content-frame">About</a></li>
                <li><a href="Review.html" target="content-frame">Reviews</a></li>
                <li><a href="contactus.html" target="content-frame">Contact</a></li>

                <li><a href="logout.php">Logout</a></li>

                <!-- <li><a href="profile.html">Profiles</a></li> -->

                <!-- <li><button onclick="toggleTheme()">Theme</button>
                </li> -->
            </ul>

            <!-- Icons and Hamburger -->
            <div class="icon-section">
                <!-- Search Bar (visible on desktop) -->
                <form class="search-form" action="search.html" target="content-frame" role="search">
                    <input type="search" name="query" placeholder="Search..." aria-label="Search products">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
                <!-- User / Cart Icons -->
                <a href="profile.php" target="content-frame" aria-label="Login"><i class="fas fa-user"></i></a>
                <a href="Cart.html" target="content-frame" aria-label="Cart"><i class="fas fa-shopping-cart"></i></a>
                <!-- Hamburger Menu (mobile only) -->
                <button class="dropdown-toggle" aria-label="Open menu" aria-expanded="false"
                    aria-controls="mobile-dropdown">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="dropdown" id="mobile-dropdown">
                    <a href="KickWalk.php" target="_self">Home</a>
                    <a href="men_shoes.html" target="_self">Men's Shoes</a>
                    <a href="women_shoes.html" target="_self">Women's Shoes</a>
                    <a href="kid_shoes.html" target="_self">Kid's Shoes</a>
                    <a href="sports_shoes.html" target="_self">Sports Shoes</a>
                    <a href="Product.html" target="_self">Products</a>
                    <a href="login.php" target="_self">Login</a>
                    <a href="register.php" target="_self">Register</a>
                    <a href="Review.html" target="_self">Reviews</a>
                    <a href="contactus.html" target="_self">Contact</a>
                    <a href="Checkout.html" target="_self">Checkout</a>
                    <a href="About.html" target="_self">About</a>
                </div>
            </div>
        </nav>
    </header>
    <main>

        <!-- <h1 align="center">Welcome to Shoes<span style="color:red;"> Collection</span></h1> -->
<div class="slider">
  <div class="slides">
    <div class="slide fade">
      <img src="https://i.pinimg.com/1200x/b5/47/a4/b547a4fbaab6b69721c4a6e10387e843.jpg" alt="Slide 1">
    </div>
    <div class="slide fade">
      <img src="https://i.pinimg.com/1200x/e4/64/7f/e4647f802b8a3ecb0c22da0c1f1c3d5c.jpg" alt="Slide 2">
    </div>
    <div class="slide fade">
      <img src="https://i.pinimg.com/1200x/d8/5d/96/d85d964be14056e8ae8f1ec538f99b3a.jpg" alt="Slide 3">
    </div>
  </div>

  <!-- ✅ Add these -->
  <a class="prev" onclick="changeSlide(-1)">&#10094;</a>
  <a class="next" onclick="changeSlide(1)">&#10095;</a>
</div>

        <!-- Title -->

        <!-- Banner Image -->
        <!-- <div class="images" style="text-align: center;">
            <img src="https://www.chikoshoes.com/wp-content/uploads/2018/03/white-shoe-trend-street-style-5.jpg"
                alt="Shoe Collection Banner">
        </div> -->
        <p class="welcome-message">
  Welcome, <span><?php echo htmlspecialchars($_SESSION['name']); ?>!</span>
</p>
        <!-- Categories -->
        <h1 class="section-title" align="center">Top <span style="color:red;">Categories</span></h1>
        <div class="top-categories">
            <!-- Each image links to category -->
            <a href="men_shoes.html">
                <img src="https://www.campusshoes.com/cdn/shop/files/Men_d20cacdc-584d-45c8-9a83-fa3a0d2f748a_460x.jpg?v=1667386512"
                    alt="Men's Shoes"><br><label>Men's Shoes</label>
            </a>
            <a href="women_shoes.html">
                <img src="https://www.campusshoes.com/cdn/shop/files/Women_98d08ea4-2231-459b-bbf2-f3eb806655b9_460x.jpg?v=1667386497"
                    alt="Women's Shoes"><br><label>Women's Shoes</label>
            </a>
            <a href="sports_shoes.html">
                <img src="sports.jpg" alt="Running Shoes"><br> <label>Sports Shoes</label>
            </a>
            <a href="kid_shoes.html">
                <img src="https://www.campusshoes.com/cdn/shop/files/Kids_dfc625a6-b691-4b19-9fe5-c4ac14df500e_460x.jpg?v=1667386523"
                    alt="Kids Shoes"><br><label>Kid's Shoes</label>
            </a>
        </div>

        <!-- Trending Section -->
        <section class="trending-shoes">
            <h1 align="center">Our Trending <span style="color:red;">Collection</span></h1>
            <div class="products">
    <!-- Product 1 -->
    <div class="card">
      <img src="https://m.media-amazon.com/images/I/81rznOJe1IL._UY1000_.jpg" alt="Nike Air">
      <h3>Nike Air</h3>
      <p>₹3500</p>
      <input type="number" min="1" value="1" id="qty1">
      <button onclick="addToCart('Nike Air', 3500, document.getElementById('qty1').value, 'https://m.media-amazon.com/images/I/81rznOJe1IL._UY1000_.jpg')">Add to Cart</button>
    </div>

    <!-- Product 2 -->
    <div class="card">
      <img src="https://image.made-in-china.com/2f0j00nPRbBFJmwqgI/Boys-Shoes-Children-s-Sports-Shoes-Summer-2024-New-Medium-Children-s-Single-Mesh-Breathable-Running-Shoes.webp" alt="Adidas Runner">
      <h3>Adidas Runner</h3>
      <p>₹4200</p>
      <input type="number" min="1" value="1" id="qty2">
      <button onclick="addToCart('Adidas Runner', 4200, document.getElementById('qty2').value, 'https://image.made-in-china.com/2f0j00nPRbBFJmwqgI/Boys-Shoes-Children-s-Sports-Shoes-Summer-2024-New-Medium-Children-s-Single-Mesh-Breathable-Running-Shoes.webp')">Add to Cart</button>
    </div>

    <!-- Product 3 -->
    <div class="card">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS2UFH96tW7IJwPRpdv6HPuR7Y79PX_rY2AGg&s" alt="Puma Street">
      <h3>Puma Street</h3>
      <p>₹2800</p>
      <input type="number" min="1" value="1" id="qty3">
      <button onclick="addToCart('Puma Street', 2800, document.getElementById('qty3').value, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS2UFH96tW7IJwPRpdv6HPuR7Y79PX_rY2AGg&s')">Add to Cart</button>
    </div>

    <!-- Product 4 -->
    <div class="card">
      <img src="https://www.jiomart.com/images/product/original/rvsogigmpw/axter-casual-shoes-for-women-product-images-rvsogigmpw-0-202310041636.jpg?im=Resize=(600,750)" alt="Nike Air">
      <h3>Nike Air</h3>
      <p>₹1500</p>
      <input type="number" min="1" value="1" id="qty4">
      <button onclick="addToCart('Nike Air', 3500, document.getElementById('qty4').value, 'https://www.jiomart.com/images/product/original/rvsogigmpw/axter-casual-shoes-for-women-product-images-rvsogigmpw-0-202310041636.jpg?im=Resize=(600,750)')">Add to Cart</button>
    </div>

    <!-- Product 5 -->
    <div class="card">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSf1YEaLcJ3lgDLYJcrSvvbgxs3BLc6tD3xLA&s" alt="Adidas Runner">
      <h3>Style Heel</h3>
      <p>₹4200</p>
      <input type="number" min="1" value="1" id="qty5">
      <button onclick="addToCart('Adidas Runner', 4200, document.getElementById('qty5').value, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSf1YEaLcJ3lgDLYJcrSvvbgxs3BLc6tD3xLA&s')">Add to Cart</button>
    </div>

    <!-- Product 6 -->
    <div class="card">
      <img src="https://www.aldoshoes.in/on/demandware.static/-/Sites-aldo_storefront_catalog/default/dw5519baaf/blockheelshoesCT.png">
      <h3>Puma Street</h3>
      <p>₹2800</p>
      <input type="number" min="1" value="1" id="qty6">
      <button onclick="addToCart('Puma Street', 2800, document.getElementById('qty6').value, 'https://www.aldoshoes.in/on/demandware.static/-/Sites-aldo_storefront_catalog/default/dw5519baaf/blockheelshoesCT.png')">Add to Cart</button>
    </div>

      <!-- Product 7 -->
    <div class="card">
      <img src="https://i5.walmartimages.com/seo/NIKE-AIR-JORDAN-JZOOM-SEPARATE-TRAINERS-BASKETBALL-MEN-SHOES-WHITE-SIZE-10-5-NEW_130a6905-8526-4f60-95e6-8b9f1ac8b9db.99016b1b5294c989a101ba03458a5c51.jpeg" alt="Nike Air">
      <h3>Nike Basketball Shoes</h3>
      <p>₹2500</p>
      <input type="number" min="1" value="1" id="qty1">
      <button onclick="addToCart('Nike Air', 3500, document.getElementById('qty1').value, 'https://i5.walmartimages.com/seo/NIKE-AIR-JORDAN-JZOOM-SEPARATE-TRAINERS-BASKETBALL-MEN-SHOES-WHITE-SIZE-10-5-NEW_130a6905-8526-4f60-95e6-8b9f1ac8b9db.99016b1b5294c989a101ba03458a5c51.jpeg')">Add to Cart</button>
    </div>

    <!-- Product 8 -->
    <div class="card">
      <img src="https://cdn.luxe.digital/media/20230927084701/best-jordans-of-all-time-ranking-list-luxe-digital-1200x600.jpg.webp" alt="Adidas Runner">
      <h3>Air Jorden</h3>
      <p>₹4200</p>
      <input type="number" min="1" value="1" id="qty2">
      <button onclick="addToCart('Adidas Runner', 4200, document.getElementById('qty2').value, 'https://cdn.luxe.digital/media/20230927084701/best-jordans-of-all-time-ranking-list-luxe-digital-1200x600.jpg.webp')">Add to Cart</button>
    </div>

    <!-- Product 9 -->
    <div class="card">
      <img src="https://i.etsystatic.com/24907320/r/il/761180/2885048790/il_1588xN.2885048790_rlwy.jpg" alt="Puma Street">
      <h3>Kid Street</h3>
      <p>₹1800</p>
      <input type="number" min="1" value="1" id="qty3">
      <button onclick="addToCart('Puma Street', 2800, document.getElementById('qty3').value, 'https://i.etsystatic.com/24907320/r/il/761180/2885048790/il_1588xN.2885048790_rlwy.jpg')">Add to Cart</button>
    </div>

    <!-- Product 10 -->
    <div class="card">
      <img src="https://egoss.in/cdn/shop/files/GS-345_BLACK.jpg?v=1753878980&width=1000" alt="Nike Air">
      <h3>Leather Formal</h3>
      <p>₹3500</p>
      <input type="number" min="1" value="1" id="qty4">
      <button onclick="addToCart('Nike Air', 3500, document.getElementById('qty4').value, 'https://egoss.in/cdn/shop/files/GS-345_BLACK.jpg?v=1753878980&width=1000')">Add to Cart</button>
    </div>

        </section>

        <hr />

        <!-- Footer -->
        <footer>
            <div class="social-icon">
                <a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook"></i> Facebook</a> |
                <a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i> Instagram</a> |
                <a href="https://www.twitter.com/" target="_blank"><i class="fab fa-twitter"></i> Twitter</a>
                <br /><br />
                <strong>Contact Us:</strong> Email:<a href="#">support@kickwalk.com</a> |
                Phone: +91-1234567890
                <br /><br />
                &copy; 2025 KickWalk. All rights reserved.
            </div>
        </footer>
    </main>
    <script>
  let slideIndex = 1;
  showSlides(slideIndex);

  // Next/previous controls
  function changeSlide(n) {
    showSlides(slideIndex += n);
  }

  function showSlides(n) {
    let slides = document.getElementsByClassName("slide");
    if (n > slides.length) { slideIndex = 1 }
    if (n < 1) { slideIndex = slides.length }
    for (let i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
    }
    slides[slideIndex - 1].style.display = "block";
  }

  // Auto slide
  setInterval(() => {
    changeSlide(1);
  }, 3000);

  // Theme toggle
  function toggleTheme() {
    document.body.classList.toggle("dark-mode");
    localStorage.setItem("theme",
      document.body.classList.contains("dark-mode") ? "dark" : "light"
    );
  }

  // Load saved theme
  window.onload = function () {
    if (localStorage.getItem("theme") === "dark") {
      document.body.classList.add("dark-mode");
    }
  }

    function addToCart(name, price, qty, image) {
    qty = parseInt(qty);
    if (isNaN(qty) || qty <= 0) {
        showNotification("Please enter a valid quantity", "error");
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
    showNotification(name + " added to cart!", "success");
    
    // Add haptic feedback
    if ('vibrate' in navigator) {
        navigator.vibrate(100);
    }
    }
    
    // Enhanced notification system
    function showNotification(message, type = 'info') {
      const notification = document.createElement('div');
      notification.className = `notification notification-${type}`;
      notification.innerHTML = `
        <div class="notification-content">
          <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
          <span>${message}</span>
          <button onclick="this.parentElement.parentElement.remove()" aria-label="Close notification">
            <i class="fas fa-times"></i>
          </button>
        </div>
      `;
      
      notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'error' ? '#dc3545' : type === 'success' ? '#28a745' : '#007bff'};
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        z-index: 1000;
        max-width: 350px;
        animation: slideInRight 0.3s ease-out;
        backdrop-filter: blur(10px);
      `;
      
      const content = notification.querySelector('.notification-content');
      content.style.cssText = `
        display: flex;
        align-items: center;
        gap: 12px;
      `;
      
      const closeBtn = content.querySelector('button');
      closeBtn.style.cssText = `
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        transition: background 0.2s ease;
      `;
      
      closeBtn.addEventListener('mouseenter', () => {
        closeBtn.style.background = 'rgba(255, 255, 255, 0.2)';
      });
      
      closeBtn.addEventListener('mouseleave', () => {
        closeBtn.style.background = 'none';
      });
      
      document.body.appendChild(notification);
      
      setTimeout(() => {
        if (notification.parentElement) {
          notification.style.animation = 'slideOutRight 0.3s ease-in';
          setTimeout(() => notification.remove(), 300);
        }
      }, 4000);
    }
    
    // Add notification animations
    const notificationStyle = document.createElement('style');
    notificationStyle.textContent = `
      @keyframes slideInRight {
        from {
          transform: translateX(100%);
          opacity: 0;
        }
        to {
          transform: translateX(0);
          opacity: 1;
        }
      }
      
      @keyframes slideOutRight {
        from {
          transform: translateX(0);
          opacity: 1;
        }
        to {
          transform: translateX(100%);
          opacity: 0;
        }
      }
      
      @media (max-width: 480px) {
        .notification {
          right: 10px !important;
          left: 10px !important;
          max-width: none !important;
        }
      }
    `;
    document.head.appendChild(notificationStyle);
        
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
</script>

<script src="mobile-nav.js" defer></script>

</body>

</html>