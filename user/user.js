// Handle registration
const registerForm = document.getElementById("registerForm");
if (registerForm) {
  registerForm.addEventListener("submit", function (e) {
    e.preventDefault();

    const username = document.getElementById("username").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    // Save user in localStorage
    localStorage.setItem("user", JSON.stringify({ username, email, password }));
    alert("Registration successful! You can now login.");
    window.location.href = "login.html";
  });
}

// Handle login
const loginForm = document.getElementById("loginForm");
if (loginForm) {
  loginForm.addEventListener("submit", function (e) {
    e.preventDefault();

    const loginUsername = document.getElementById("loginUsername").value;
    const loginPassword = document.getElementById("loginPassword").value;

    const savedUser = JSON.parse(localStorage.getItem("user"));

    if (
      savedUser &&
      loginUsername === savedUser.username &&
      loginPassword === savedUser.password
    ) {
      alert("Login successful!");
      // Redirect to home or dashboard
      window.location.href = "index.html";
    } else {
      alert("Invalid username or password.");
    }
  });
}

