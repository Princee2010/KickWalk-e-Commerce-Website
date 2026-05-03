<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="header.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage users</title>
</head>

<body>

  <header>
    <nav class="navbar" aria-label="Main">
      <!-- Logo and Brand -->
      <div class="logo-section">
        <a href="KickWalk.html" class="logo-link" aria-label="KickWalk Home" target="content-frame">
          <img
            src="https://img.freepik.com/premium-vector/swoosh-letter-kw-logo-design-business-company-identity-water-wave-kw-logo-with-modern-trendy_754537-783.jpg"
            alt="KickWalk Company Logo" class="logo">
        </a>
        <span class="brand">KickWalk</span>
      </div>

      <!-- Navigation Links -->
      <ul class="nav-links" id="navLinks">
        <li><a href="admin.html" target="content-frame">Home</a></li>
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

        <li><a href="product_crud.html" target="content-frame">product_crud</a></li>
        <li><a href="manage_users.php" target="content-frame">user_profile</a></li>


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
        <a href="login.php" target="content-frame" aria-label="Login"><i class="fas fa-user"></i></a>
        <a href="Cart.html" target="content-frame" aria-label="Cart"><i class="fas fa-shopping-cart"></i></a>
        <!-- Hamburger Menu (mobile only) -->
        <button class="dropdown-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-dropdown">
          <i class="fas fa-bars"></i>
        </button>
        <div class="dropdown" id="mobile-dropdown">
          <a href="KickWalk.html" target="_self">Home</a>
          <a href="men_shoes.html" target="_self">Men's Shoes</a>
          <a href="women_shoes.html" target="_self">Women's Shoes</a>
          <a href="kid_shoes.html" target="_self">Kid's Shoes</a>
          <a href="sports_shoes.html" target="_self">Sports Shoes</a>
          <a href="Product.html" target="_self">Products</a>
          <a href="login.html" target="_self">Login</a>
          <a href="register.html" target="_self">Register</a>
          <a href="Review.html" target="_self">Reviews</a>
          <a href="contactus.html" target="_self">Contact</a>
          <a href="Checkout.html" target="_self">Checkout</a>
          <a href="About.html" target="_self">About</a>
        </div>
      </div>
    </nav>
  </header>
<?php
session_start();

// Database connection
include("db.php");

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM register WHERE id=$id");
    $_SESSION['msg'] = "User deleted successfully!";
    header("Location: manage_users.php");
    exit();
}

// Handle Update
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    if ($password) {
        $stmt = $conn->prepare("UPDATE register SET name=?, email=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE register SET name=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $email, $id);
    }
    $stmt->execute();
    $stmt->close();

    $_SESSION['msg'] = "User updated successfully!";
    header("Location: manage_users.php");
    exit();
}

// Fetch users
$result = $conn->query("SELECT * FROM register ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users - KickWalk</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f8f8f8; margin: 0; padding: 20px; }
    h1 { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
    th { background: #333; color: white; }
    .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; }
    .delete { background: crimson; color: white; }
    .edit { background: #333; color: white; }
    .msg { margin: 10px 0; color: green; text-align: center; }
    .form-popup { display: none; position: fixed; top: 20%; left: 35%; width: 30%; background: #fff; border: 1px solid #ccc; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.3); }
    .close { float: right; cursor: pointer; color: red; font-weight: bold; }
  </style>
</head>
<body>

  <h1>👤 Manage Registered Users</h1>

  <?php if (isset($_SESSION['msg'])) { echo "<p class='msg'>".$_SESSION['msg']."</p>"; unset($_SESSION['msg']); } ?>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Password (Hash)</th>
      <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><small><?= $row['password'] ?></small></td>
        <td>
          <button class="edit" onclick="openForm(<?= $row['id'] ?>, '<?= htmlspecialchars($row['name']) ?>', '<?= htmlspecialchars($row['email']) ?>')">✏ Edit</button>
          <a class="delete btn" href="manage_users.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this user?')">🗑 Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>

  <!-- Edit Form Popup -->
  <div class="form-popup" id="editForm">
    <span class="close" onclick="document.getElementById('editForm').style.display='none'">&times;</span>
    <h2>Edit User</h2>
    <form method="POST" action="manage_users.php">
      <input type="hidden" id="editId" name="id">
      <label>Name:</label>
      <input type="text" id="editName" name="name" required><br><br>
      <label>Email:</label>
      <input type="email" id="editEmail" name="email" required><br><br>
      <label>New Password (leave blank to keep current):</label>
      <input type="password" name="password"><br><br>
      <button type="submit" name="update">Update</button>
    </form>
  </div>

  <script>
    function openForm(id, name, email) {
      document.getElementById("editId").value = id;
      document.getElementById("editName").value = name;
      document.getElementById("editEmail").value = email;
      document.getElementById("editForm").style.display = "block";
    }
  </script>

</body>
</html>
