<?php
session_start(); // start session for messages if needed

// Database connection
include("db.php");


// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    // Basic validation
    if (empty($name) || empty($email) || empty($pass)) {
        $_SESSION['register_error'] = "All fields are required.";
        header("Location: register.html");
        exit();
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = "Invalid email format.";
        header("Location: register.html");
        exit();
    }

    // Hash password
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    // Check if email already exists
    $stmtCheck = $conn->prepare("SELECT id FROM register WHERE email=?");
    $stmtCheck->bind_param("s", $email);
    $stmtCheck->execute();
    $stmtCheck->store_result();
    if ($stmtCheck->num_rows > 0) {
        $_SESSION['register_error'] = "Email already registered.";
        $stmtCheck->close();
        header("Location: register.html");
        exit();
    }
    $stmtCheck->close();

    // Insert user
    $stmt = $conn->prepare("INSERT INTO register (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['register_success'] = "Registration successful! Please login.";
        header("Location: login.html"); // redirect to login page
        exit();
    } else {
        $_SESSION['register_error'] = "Error: " . $stmt->error;
        header("Location: register.html");
        exit();
    }

    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Page</title>
  <link rel="stylesheet" href="register.css">
  <style>
    .error-message { color: red; font-size: 14px; }
    .hint { color: #888; }
  </style>
</head>
<body>
  <iframe src="header.html"></iframe>

  <div class="register-box">
    <h2 align="center">Create Your Account</h2>
    <hr>

    <form action="register.php" method="POST" onsubmit="return validateRegisterForm()">
      <label>Full Name:</label><br>
      <input type="text" id="name" name="name" placeholder="Enter your name" onfocus="showHint('nameHint')">
      <small id="nameHint" class="hint"></small>
      <span class="error-message" id="nameError"></span>

      <label>Email Address:</label><br>
      <input type="text" id="email" name="email" placeholder="Enter your Email" onfocus="showHint('emailHint')">
      <small id="emailHint" class="hint"></small>
      <span class="error-message" id="emailError"></span>

      <label>Password:</label><br>
      <input type="password" id="password" name="password" placeholder="Enter Password" onfocus="showHint('passHint')">
      <small id="passHint" class="hint"></small>
      <span class="error-message" id="passError"></span>

      <label>Confirm Password:</label><br>
      <input type="password" id="confirm" name="confirm" placeholder="Confirm Password" onfocus="showHint('confirmHint')">
      <small id="confirmHint" class="hint"></small>
      <span class="error-message" id="confirmError"></span>

      <div class="show-pass">
        <input type="checkbox" onclick="showRegisterPasswords()"> Show Password
      </div>

      <button type="submit" value="Register">Register</button>
    </form>

    <p>Already have an account? <a href="login.html">Login here</a></p>
  </div>

  <script>
    function showRegisterPasswords() {
      let pass = document.getElementById("password");
      let confirm = document.getElementById("confirm");
      let newType = pass.type === "password" ? "text" : "password";
      pass.type = newType;
      confirm.type = newType;
    }

    function validateRegisterForm() {
      let valid = true;

      // Clear previous error messages
      document.getElementById("nameError").textContent = "";
      document.getElementById("emailError").textContent = "";
      document.getElementById("passError").textContent = "";
      document.getElementById("confirmError").textContent = "";

      let name = document.getElementById("name").value.trim();
      let email = document.getElementById("email").value.trim();
      let password = document.getElementById("password").value;
      let confirm = document.getElementById("confirm").value;

      if (name.length < 2 || !/^[a-zA-Z\s]+$/.test(name)) {
        document.getElementById("nameError").textContent = "Please enter a valid name (letters only, min 2 chars).";
        valid = false;
      }

      let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(email)) {
        document.getElementById("emailError").textContent = "Please enter a valid email address.";
        valid = false;
      }

      if (password.length < 8 || password.length > 16) {
        document.getElementById("passError").textContent = "Password must be 8-16 characters.";
        valid = false;
      } else if (!/[A-Z]/.test(password)) {
        document.getElementById("passError").textContent = "Password must have at least one uppercase letter.";
        valid = false;
      } else if (!/[a-z]/.test(password)) {
        document.getElementById("passError").textContent = "Password must have at least one lowercase letter.";
        valid = false;
      } else if (!/[^a-zA-Z0-9]/.test(password)) {
        document.getElementById("passError").textContent = "Password must have at least one special character.";
        valid = false;
      }

      if (password !== confirm) {
        document.getElementById("confirmError").textContent = "Passwords do not match.";
        valid = false;
      }

      return valid;
    }
  </script>
</body>
</html>
