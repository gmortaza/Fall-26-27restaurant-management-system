function getErrorElement(id) {
  if (id === "email") {
    return document.getElementById("emailError");
  }
  return document.getElementById(id + "_error");
}
function showError(id, message) {
  const field = document.getElementById(id);
  let span = getErrorElement(id);

  if (!span && field && field.parentNode) {
    span = document.createElement("span");
    span.id = id + "_error";
    span.className = "error";
    span.style.color = "red";
    field.parentNode.appendChild(span);
  }
  if (span) {
    span.textContent = message;
  }
}
function clearErrors(ids) {
  for (const id of ids) {
    const span = getErrorElement(id);
    if (span) {
      span.textContent = "";
    }
  }
}

function validateLogin() {
  const email = document.getElementById("email")?.value.trim() ?? "";
  const password = document.getElementById("password")?.value ?? "";
  let isValid = true;

  clearErrors(["email", "password"]);
  if (email === "") {
    showError("email", "Please enter your email.");
    isValid = false;
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showError("email", "Enter a valid email address.");
    isValid = false;
  }
  if (password === "") {
    showError("password", "Please enter your password.");
    isValid = false;
  } else if (password.length < 6) {
    showError("password", "Password must be at least 6 characters.");
    isValid = false;
  }
  return isValid;
}

function fillDemo(button) {
  const emailInput = document.getElementById("email");
  const passwordInput = document.getElementById("password");
  if (emailInput) emailInput.value = button.getAttribute("data-email") || "";
  if (passwordInput) passwordInput.value = button.getAttribute("data-password") || "";
  clearErrors(["email", "password"]);
}
function showForm(name) {
  const ids = ["login", "signup", "forgot"];
  for (const id of ids) {
    const el = document.getElementById(id);
    if (el) {
      el.style.display = id === name ? "block" : "none";
    }
  }

  const credentials = document.getElementById("credentials");
  if (credentials) {
    credentials.style.display = name === "login" ? "block" : "none";
  }
}
function checkSignup() {
  const name = document.getElementById("full_name")?.value.trim() ?? "";
  const email = document.getElementById("new_email")?.value.trim() ?? "";
  const password = document.getElementById("new_password")?.value ?? "";
  const phone = document.getElementById("phone")?.value.trim() ?? "";
  const registerBtn = document.getElementById("register");

  if (registerBtn) {
    registerBtn.disabled = !(name !== "" && email !== "" && password !== "" && phone !== "");
  }
}
function validateSignup() {
  const name = document.getElementById("full_name")?.value.trim() ?? "";
  const email = document.getElementById("new_email")?.value.trim() ?? "";
  const password = document.getElementById("new_password")?.value ?? "";
  const phone = document.getElementById("phone")?.value.trim() ?? "";
  let isValid = true;

  clearErrors(["full_name", "new_email", "new_password", "phone"]);
  if (name.length < 3) {
    showError("full_name", "Name must be at least 3 characters.");
    isValid = false;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showError("new_email", "Enter a valid email.");
    isValid = false;
  }
  if (password.length < 6) {
    showError("new_password", "Password must be at least 6 characters.");
    isValid = false;
  }
  if (!/^01\d{9}$/.test(phone)) {
    showError("phone", "Phone must be an 11-digit number starting with 01.");
    isValid = false;
  }
  return isValid;
}

function validateForgot() {
  const email = document.getElementById("forgot_email")?.value.trim() ?? "";
  clearErrors(["forgot_email"]);

  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showError("forgot_email", "Enter a valid email.");
    return false;
  }
  return true;
}
window.addEventListener("load", function () {
  showForm(document.querySelector("#signup[data-open]") ? "signup" : "login");
  for (const id of ["full_name", "new_email", "new_password", "phone"]) {
    const input = document.getElementById(id);
    if (input) {
      input.addEventListener("input", checkSignup);
    }
  }
  checkSignup();
});
