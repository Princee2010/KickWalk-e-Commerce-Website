<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>KickWalk | Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body,
    html {
      height: 100%;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .hero {

      background-image: url('https://baccabucci.com/cdn/shop/products/MG_5242.jpg?v=1633514122');
      background-size: cover;
      background-position: center;
      height: 100vh;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 20px;
    }

    .hero h1 {
      font-size: 60px;
      letter-spacing: 5px;
      font-weight: bold;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
    }

    .hero p {
      font-size: 20px;
      margin: 20px 0;
      max-width: 600px;
      text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.5);
    }

    .hero a.button {
      padding: 12px 25px;
      background-color: #ff6600;
      color: white;
      text-decoration: none;
      font-size: 18px;
      border-radius: 5px;
      transition: background 0.3s;
    }

    .hero a.button:hover {
      background-color: #e05500;
    }

    .credit {
      text-align: center;
      font-size: 14px;
      margin-top: 10px;
      background: #f4f4f4;
      padding: 10px;
    }

    .credit a {
      color: #333;
      text-decoration: underline;
    }

    footer {
      font-size: 0.95em;
      background-color: #000000;
      color: #ffffff;
      padding: 20px;
      text-align: center;
    }

    footer a {
      color: #ffcc00;
      text-decoration: none;
      margin: 0 5px;
    }

    footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <div class="hero">
    <h1>KickWalk</h1>
    <p>Step into style with the latest collection of men's, women's, and kids' shoes. Trendy. Comfortable. You.</p>
    <a href="index.php" class="button">Shop Now</a>
  </div>


  <footer>
    <div class="social-icon">
      <a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook"></i> Facebook</a> |
      <a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i> Instagram</a> |
      <a href="https://www.twitter.com/" target="_blank"><i class="fab fa-twitter"></i> Twitter</a>
      <br /><br />
      <strong>Contact Us:</strong> Email: <a href="mailto:support@kickwalk.com">support@kickwalk.com</a> |
      Phone: +91-1234567890
      <br /><br />
      &copy; 2025 KickWalk. All rights reserved.
    </div>
  </footer>

</body>
</html>
