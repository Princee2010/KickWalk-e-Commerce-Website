<?php
session_start();
include "db.php"; // 🔹 your database connection file

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user from DB
$sql = "SELECT * FROM register WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update details
if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    $errors = [];
    
    if (empty($name) || strlen($name) < 2) {
        $errors[] = "Name must be at least 2 characters long.";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    
    // Check if email already exists for another user
    if (empty($errors)) {
        $checkEmail = "SELECT id FROM register WHERE email = ? AND id != ?";
        $stmtCheck = $conn->prepare($checkEmail);
        $stmtCheck->bind_param("si", $email, $user_id);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();
        if ($resultCheck->num_rows > 0) {
            $errors[] = "This email is already registered by another user.";
        }
        $stmtCheck->close();
    }
    
    if (empty($errors)) {
        // Only update password if provided
        if (!empty($password)) {
            if (strlen($password) < 8 || strlen($password) > 16) {
                $errors[] = "Password must be 8-16 characters long.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $update = "UPDATE register SET name=?, email=?, password=? WHERE id=?";
                $stmt = $conn->prepare($update);
                $stmt->bind_param("sssi", $name, $email, $hashedPassword, $user_id);
            }
        } else {
            $update = "UPDATE register SET name=?, email=? WHERE id=?";
            $stmt = $conn->prepare($update);
            $stmt->bind_param("ssi", $name, $email, $user_id);
        }
        
        if ($stmt->execute()) {
            echo "<script>alert('✅ Profile updated successfully!'); window.location='profile.php';</script>";
        } else {
            echo "<script>alert('❌ Error updating profile: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('❌ " . implode('\\n', $errors) . "');</script>";
    }
}

// Delete account
if (isset($_POST['delete'])) {
    $delete = "DELETE FROM register WHERE id=?";
    $stmt = $conn->prepare($delete);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        session_destroy();
        echo "<script>alert('🗑️ Account deleted successfully!'); window.location='register.php';</script>";
    } else {
        echo "<script>alert('❌ Error deleting account');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile - KickWalk</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* CSS Reset and Base Styles */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body { 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
      background: #f8f8f8;
      min-height: 100vh;
      padding: 10px;
      line-height: 1.6;
    }

    /* Main Container */
    .profile-container {
      max-width: 100%;
      width: 100%;
      margin: 0 auto;
      padding: 0;
    }

    .profile-card { 
      max-width: 600px; 
      margin: 20px auto; 
      background: rgba(255, 255, 255, 0.95); 
      padding: 25px;
      border-radius: 20px; 
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Header */
    .profile-header {
      text-align: center;
      margin-bottom: 30px;
      padding-bottom: 20px;
      border-bottom: 2px solid #f0f0f0;
    }

    h1 { 
      color: #333;
      font-size: clamp(1.8rem, 4vw, 2.5rem);
      margin-bottom: 10px;
      font-weight: 700;
    }

    .profile-subtitle {
      color: #666;
      font-size: 1rem;
      margin-bottom: 0;
    }

    /* User Info Card */
    .user-info {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 25px;
      border-left: 5px solid #667eea;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .user-info h3 {
      margin: 0 0 15px 0;
      color: #333;
      font-size: 1.3rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .user-info p {
      margin: 8px 0;
      color: #555;
      font-size: 0.95rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .user-info i {
      color: #667eea;
      width: 16px;
    }

    /* Form Styles */
    .form-group {
      margin-bottom: 20px;
    }

    label { 
      display: block; 
      margin-bottom: 8px; 
      font-weight: 600;
      color: #555;
      font-size: 0.95rem;
    }

    input, textarea { 
      width: 100%; 
      padding: 14px 16px; 
      border: 2px solid #e1e5e9; 
      border-radius: 12px; 
      font-size: 16px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.9);
      font-family: inherit;
    }

    input:focus, textarea:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
      background: white;
      transform: translateY(-1px);
    }

    textarea {
      resize: vertical;
      min-height: 80px;
    }

    /* Password Field Container */
    .password-container {
      position: relative;
    }

    .password-toggle {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #666;
      cursor: pointer;
      font-size: 18px;
      padding: 0;
      width: auto;
      margin: 0;
      transition: color 0.2s ease;
    }

    .password-toggle:hover {
      color: #667eea;
    }

    /* Button Styles */
    .button-group {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-top: 25px;
    }

    button { 
      width: 100%; 
      padding: 14px 20px; 
      border: none; 
      border-radius: 12px; 
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    button:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    .btn-update { 
      background: linear-gradient(135deg, #28a745, #20c997); 
      color: white; 
      box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .btn-update:hover:not(:disabled) { 
      background: linear-gradient(135deg, #218838, #1ea085);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
    }

    .btn-delete { 
      background: linear-gradient(135deg, #dc3545, #e74c3c); 
      color: white; 
      box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    }

    .btn-delete:hover:not(:disabled) { 
      background: linear-gradient(135deg, #b52a37, #c0392b);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
    }

    .btn-logout { 
      background: linear-gradient(135deg, #007bff, #6c5ce7); 
      color: white; 
      box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
    }

    .btn-logout:hover:not(:disabled) { 
      background: linear-gradient(135deg, #0056b3, #5f3dc4);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 123, 255, 0.4);
    }

    /* Loading State */
    .loading {
      opacity: 0.7;
      pointer-events: none;
    }

    .loading::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 20px;
      height: 20px;
      margin: -10px 0 0 -10px;
      border: 2px solid transparent;
      border-top: 2px solid currentColor;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Mobile Responsive Design */
    @media (max-width: 768px) {
      body {
        padding: 5px;
      }

      .profile-card {
        margin: 10px auto;
        padding: 20px;
        border-radius: 15px;
      }

      h1 {
        font-size: 1.8rem;
      }

    .user-info {
        padding: 15px;
      }

      .user-info h3 {
        font-size: 1.1rem;
      }

      .user-info p {
        font-size: 0.9rem;
      }

      input, textarea, button {
        font-size: 16px; /* Prevents zoom on iOS */
      }

      .button-group {
        gap: 10px;
      }
    }

    @media (max-width: 480px) {
      .profile-card {
        padding: 15px;
        margin: 5px auto;
      }

      .user-info {
        padding: 12px;
      }

    .user-info h3 {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
      }

      .user-info p {
        flex-direction: column;
        align-items: flex-start;
        gap: 3px;
      }

      button {
        padding: 12px 16px;
        font-size: 15px;
      }
    }

    /* Dark mode support */
    @media (prefers-color-scheme: dark) {
      .profile-card {
        background: rgba(30, 30, 30, 0.95);
        color: #fff;
      }

      h1, .user-info h3 {
        color: #fff;
      }

      .user-info {
        background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
      }

    .user-info p {
        color: #cbd5e0;
      }

      input, textarea {
        background: rgba(45, 55, 72, 0.9);
        border-color: #4a5568;
        color: #fff;
      }

      input:focus, textarea:focus {
        background: #2d3748;
        border-color: #667eea;
      }
    }

    /* Accessibility improvements */
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }

    /* High contrast mode */
    @media (prefers-contrast: high) {
      .profile-card {
        border: 3px solid #000;
      }

      input, textarea {
        border: 2px solid #000;
      }

      button {
        border: 2px solid #000;
      }
    }
  </style>
</head>
<body>
    <iframe src="header.html" width="100%" height="130" style="border: none;"></iframe>

  <div class="profile-container">
  <div class="profile-card">
      <div class="profile-header">
        <h1><i class="fas fa-user-circle"></i> My Profile</h1>
        <p class="profile-subtitle">Manage your account settings and preferences</p>
      </div>
    
    <div class="user-info">
        <h3><i class="fas fa-hand-wave"></i> Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h3>
        <p><i class="fas fa-envelope"></i> <strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><i class="fas fa-id-badge"></i> <strong>User ID:</strong> #<?php echo htmlspecialchars($user['id']); ?></p>
    </div>
    
      <form method="POST" id="profileForm">
        <div class="form-group">
          <label for="name"><i class="fas fa-user"></i> Full Name:</label>
          <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required autocomplete="name">
        </div>

        <div class="form-group">
          <label for="email"><i class="fas fa-envelope"></i> Email Address:</label>
          <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required autocomplete="email">
        </div>

        <div class="form-group">
          <label for="password"><i class="fas fa-lock"></i> New Password (Optional):</label>
          <div class="password-container">
            <input type="password" id="password" name="password" placeholder="Leave blank to keep current password" autocomplete="new-password">
            <button type="button" class="password-toggle" onclick="togglePasswordVisibility()" aria-label="Toggle password visibility">
              <i class="fas fa-eye" id="passwordIcon"></i>
            </button>
          </div>
        </div>

        <div class="button-group">
          <button type="submit" name="update" class="btn-update">
            <i class="fas fa-save"></i> Update Profile
          </button>
          <button type="submit" name="delete" class="btn-delete" onclick="return confirmDelete();">
            <i class="fas fa-trash-alt"></i> Delete Account
          </button>
        </div>
    </form>
      
    <form action="logout.php" method="POST">
        <div class="button-group">
          <button type="submit" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Logout
          </button>
        </div>
    </form>
    </div>
  </div>
  
  <script>
    // Enhanced form validation with better UX
    document.getElementById('profileForm').addEventListener('submit', function(e) {
      const submitButton = e.submitter;
      const isDelete = submitButton && submitButton.name === 'delete';
      
      if (isDelete) return; // Skip validation for delete action
      
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      
      let errors = [];
      
      // Name validation
      if (name.length < 2) {
        errors.push('Name must be at least 2 characters long.');
        document.getElementById('name').focus();
      }
      
      // Email validation
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        errors.push('Please enter a valid email address.');
        if (errors.length === 1) document.getElementById('email').focus();
      }
      
      // Password validation (only if provided)
      if (password && (password.length < 8 || password.length > 16)) {
        errors.push('Password must be 8-16 characters long.');
        if (errors.length === 1) document.getElementById('password').focus();
      }
      
      if (errors.length > 0) {
        e.preventDefault();
        showNotification('❌ ' + errors.join('\\n'), 'error');
        return false;
      }
      
      // Show loading state
      showLoadingState(submitButton);
    });
    
    // Password visibility toggle
    function togglePasswordVisibility() {
      const passwordInput = document.getElementById('password');
      const passwordIcon = document.getElementById('passwordIcon');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.className = 'fas fa-eye-slash';
      } else {
        passwordInput.type = 'password';
        passwordIcon.className = 'fas fa-eye';
      }
    }
    
    // Enhanced delete confirmation
    function confirmDelete() {
      return confirm('⚠️ Are you absolutely sure you want to delete your account?\\n\\nThis action cannot be undone and will permanently remove all your data.');
    }
    
    // Show loading state for buttons
    function showLoadingState(button) {
      button.classList.add('loading');
      button.disabled = true;
      const originalText = button.innerHTML;
      button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
      
      // Reset after 10 seconds as fallback
      setTimeout(() => {
        button.classList.remove('loading');
        button.disabled = false;
        button.innerHTML = originalText;
      }, 10000);
    }
    
    // Better notification system
    function showNotification(message, type = 'info') {
      // Remove existing notifications
      const existingNotifications = document.querySelectorAll('.notification');
      existingNotifications.forEach(n => n.remove());
      
      const notification = document.createElement('div');
      notification.className = `notification notification-${type}`;
      notification.innerHTML = `
        <div class="notification-content">
          <span>${message}</span>
          <button onclick="this.parentElement.parentElement.remove()" aria-label="Close notification">
            <i class="fas fa-times"></i>
          </button>
        </div>
      `;
      
      // Add notification styles
      notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #f8f8f8;
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 1000;
        max-width: 400px;
        animation: slideIn 0.3s ease-out;
      `;
      
      const content = notification.querySelector('.notification-content');
      content.style.cssText = `
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
      `;
      
      const closeBtn = content.querySelector('button');
      closeBtn.style.cssText = `
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 0;
        font-size: 16px;
      `;
      
      document.body.appendChild(notification);
      
      // Auto remove after 5 seconds
      setTimeout(() => {
        if (notification.parentElement) {
          notification.style.animation = 'slideOut 0.3s ease-in';
          setTimeout(() => notification.remove(), 300);
        }
      }, 5000);
    }
    
    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
      @keyframes slideIn {
        from {
          transform: translateX(100%);
          opacity: 0;
        }
        to {
          transform: translateX(0);
          opacity: 1;
        }
      }
      
      @keyframes slideOut {
        from {
          transform: translateX(0);
          opacity: 1;
        }
        to {
          transform: translateX(100%);
          opacity: 0;
        }
      }
    `;
    document.head.appendChild(style);
    
    // Real-time validation feedback
    document.getElementById('name').addEventListener('input', function() {
      validateField(this, this.value.trim().length >= 2, 'Name must be at least 2 characters long');
    });
    
    document.getElementById('email').addEventListener('input', function() {
      const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value.trim());
      validateField(this, isValid, 'Please enter a valid email address');
    });
    
    document.getElementById('password').addEventListener('input', function() {
      if (this.value) {
        const isValid = this.value.length >= 8 && this.value.length <= 16;
        validateField(this, isValid, 'Password must be 8-16 characters long');
      } else {
        // Clear validation for empty password (optional field)
        this.style.borderColor = '#e1e5e9';
        const errorMsg = this.parentElement.querySelector('.error-message');
        if (errorMsg) errorMsg.remove();
      }
    });
    
    function validateField(field, isValid, errorMessage) {
      field.style.borderColor = isValid ? '#28a745' : '#dc3545';
      
      // Remove existing error message
      const existingError = field.parentElement.querySelector('.error-message');
      if (existingError) existingError.remove();
      
      // Add error message if invalid
      if (!isValid) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = errorMessage;
        errorDiv.style.cssText = `
          color: #dc3545;
          font-size: 0.85rem;
          margin-top: 5px;
          animation: fadeIn 0.3s ease-out;
        `;
        field.parentElement.appendChild(errorDiv);
      }
    }
    
    // Prevent form submission on Enter key in password field (mobile UX)
    document.getElementById('password').addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        document.querySelector('.btn-update').click();
      }
    });
    
    // Add haptic feedback for mobile devices
    function addHapticFeedback(element) {
      element.addEventListener('click', function() {
        if ('vibrate' in navigator) {
          navigator.vibrate(50); // Short vibration
        }
      });
    }
    
    // Add haptic feedback to buttons
    document.querySelectorAll('button').forEach(addHapticFeedback);
    
    // Smooth scroll to top on form submission errors
    function scrollToError() {
      const firstError = document.querySelector('.error-message');
      if (firstError) {
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    }
    
    // Initialize tooltips for better UX
    document.querySelectorAll('[title]').forEach(element => {
      element.addEventListener('mouseenter', showTooltip);
      element.addEventListener('mouseleave', hideTooltip);
    });
    
    function showTooltip(e) {
      // Implementation for custom tooltips if needed
    }
    
    function hideTooltip(e) {
      // Implementation for custom tooltips if needed
    }
  </script>
</body>
</html>
