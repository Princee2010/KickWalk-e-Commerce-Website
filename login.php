<?php
session_start();

// Initialize error variables
$emailError = "";
$passError = "";

// Database connection
include("db.php");


// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Server-side validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address.";
    }

    if (strlen($password) < 8 || strlen($password) > 16) {
        $passError = "Password must be 8-16 characters.";
    }

    // Only check database if no validation errors
    if (empty($emailError) && empty($passError)) {
        $stmt = $conn->prepare("SELECT id, password, name FROM register WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($userId, $hashedPassword, $name);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                // Set session variables
                $_SESSION['user_id'] = $userId;
                $_SESSION['email'] = $email;
                $_SESSION['name'] = $name;

                // Optional: insert login record without duplicates for today
                $stmtCheck = $conn->prepare("SELECT id FROM user_logins WHERE user_id=? AND DATE(login_time)=CURDATE()");
                $stmtCheck->bind_param("i", $userId);
                $stmtCheck->execute();
                $stmtCheck->store_result();

               if ($stmtCheck->num_rows === 0) {
    $stmtInsert = $conn->prepare("INSERT INTO user_logins (user_id, name, email) VALUES (?, ?, ?)");
    $stmtInsert->bind_param("iss", $userId, $name, $email);
    $stmtInsert->execute();
    $stmtInsert->close();
}

                $stmtCheck->close();

                // Redirect to homepage
               // Redirect based on unique user ID
if ($userId == 11) {
    header("Location: admin.html");  // Example page for admin
} 
else {
    header("Location: index.php");  // Normal page for all users
}
exit();
            } else {
                $passError = "Incorrect password.";
            }
        } else {
            $emailError = "No account found with that email. Please register first.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login Page</title>
  <link rel="stylesheet" href="login.css">
  <style>
    .error-message {
      color: red;
      font-size: 14px;
    }

    iframe {
      width: 100%;
      height: 130px;
      border: none;
    }
  </style>
</head>

<body>
  <iframe src="header.html"></iframe>

  <div class="login-box">
    <h2 align="center">Log in</h2>

    <form action="login.php" method="POST" onsubmit="return validateForm()">
      <label>Email Address:</label><br>
      <input type="text" id="email" name="email" placeholder="Enter your Email" required
        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"><br>
      <span class="error-message"><?php echo $emailError; ?></span>

      <label>Password:</label><br>
      <input type="password" id="password" name="password" required minlength="8" maxlength="16"
        placeholder="Enter Password"><br>
      <span class="error-message"><?php echo $passError; ?></span><br>

      <div class="show-pass">
        <input type="checkbox" onclick="showPassword()"> Show Password
      </div>

      <a href="#">Forgot Password?</a><br><br>

      <button type="submit">Sign in</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register</a></p>
  </div>

  <script>
    function showPassword() {
      const passInput = document.getElementById("password");
      passInput.type = (passInput.type === "password") ? "text" : "password";
    }

    function validateForm() {
      let valid = true;
      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value;

      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        valid = false;
      }

      if (password.length < 8 || password.length > 16) {
        alert("Password must be 8-16 characters.");
        valid = false;
      }

      return valid;
    }
  </script>
</body>

</html>
