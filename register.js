function showRegisterPassword() {
      var pass = document.getElementById("password");
      var confirm = document.getElementById("confirm");
      pass.type = pass.type === "password" ? "text" : "password";
      confirm.type = confirm.type === "password" ? "text" : "password";
    }

    function checkRegister() {
      const name = document.getElementById("name").value.trim();
      const email = document.getElementById("email").value.trim();
      const username = document.getElementById("username").value.trim();
      const pass = document.getElementById("password").value;
      const confirm = document.getElementById("confirm").value;

      if (!name || !email || !username || !pass || !confirm) {
        alert("Please fill all fields.");
        return false;
      }

      if (pass.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
      }

      if (pass !== confirm) {
        alert("Passwords do not match.");
        return false;
      }

      alert("Registration successful!");
      return true;
    }




function showHint(fieldId) {
  const hints = {
    nameHint: "Please enter your full name.",
    emailHint: "Enter a valid email like user@example.com.",
    passHint: "8–16 characters with uppercase, lowercase, and special character.",
    confirmHint: "Re-enter the same password for confirmation."
  };

  // Clear all hints first
  document.querySelectorAll('.hint').forEach(h => h.textContent = '');

  // Show specific hint
  if (hints[fieldId]) {
    document.getElementById(fieldId).textContent = hints[fieldId];
  }
}
