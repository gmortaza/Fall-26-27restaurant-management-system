function fieldValue(id) {
  const el = document.getElementById(id);
  return el ? el.value.trim() : "";
}
function radioValue(name) {
  const radios = document.getElementsByName(name);
  for (const radio of radios) {
    if (radio.checked) {
      return radio.value;
    }
  }
  return "";
}
function selectedOption(id) {
  const list = document.getElementById(id);
  if (!list || list.selectedIndex < 0) return null;
  return list.options[list.selectedIndex];
}

function showElement(id, isVisible) {
  const el = document.getElementById(id);
  if (el) {
    el.style.display = isVisible ? "block" : "none";
  }
}

function setText(id, text) {
  const el = document.getElementById(id);
  if (el) {
    el.textContent = text;
  }
}

function showError(name, message) {
  setText(name + "Error", message);
  const field = document.getElementById(name);
  if (field !== null) {
    field.style.borderColor = "red";
  }
}

function clearErrors(names) {
  for (const name of names) {
    setText(name + "Error", "");
    const field = document.getElementById(name);
    if (field !== null) {
      field.style.borderColor = "";
    }
  }
}
function markServerErrors() {
  const spans = document.getElementsByClassName("error");
  for (const span of spans) {
    if (span.id !== "" && span.textContent !== "") {
      showError(span.id.replace(/Error$/, ""), span.textContent);
    }
  }
}
document.addEventListener("DOMContentLoaded", markServerErrors);

function isLengthBetween(text, min, max) {
  return text.length >= min && text.length <= max;
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isWholeNumber(text, min, max) {
  return /^\d+$/.test(text) && Number(text) >= min && Number(text) <= max;
}

function validateContact() {
  clearErrors(["name", "email", "phone"]);
  let isValid = true;

  const name = fieldValue("name");
  if (!isLengthBetween(name, 3, 60)) {
    showError("name", "Name must be 3 to 60 characters.");
    isValid = false;
  } else if (!/^[a-zA-Z-' .]+$/.test(name)) {
    showError("name", "Use letters, spaces, dots and hyphens only.");
    isValid = false;
  }

  if (!isValidEmail(fieldValue("email"))) {
    showError("email", "Please enter a valid email address.");
    isValid = false;
  }

  if (!/^01\d{9}$/.test(fieldValue("phone"))) {
    showError("phone", "Phone must be 11 digits and start with 01.");
    isValid = false;
  }

  return isValid;
}

function validatePassword() {
  clearErrors(["password"]);
  const field = document.getElementById("password");
  const password = field ? field.value : "";

  if (password.length < 8) {
    showError("password", "Password must be at least 8 characters.");
    return false;
  }
  if (!/\d/.test(password)) {
    showError("password", "Password must contain at least one digit.");
    return false;
  }
  return true;
}

function validateConfirm() {
  clearErrors(["confirm"]);
  const pass = document.getElementById("password");
  const confirm = document.getElementById("confirm");
  if (!pass || !confirm || confirm.value !== pass.value) {
    showError("confirm", "Password and Confirm Password must match.");
    return false;
  }
  return true;
}

const MONTH_NAMES = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

function showDate(text) {
  const parts = String(text).split("-");
  if (parts.length !== 3) return String(text);
  const monthIdx = Number(parts[1]) - 1;
  return `${parts[2]} ${MONTH_NAMES[monthIdx] ?? parts[1]} ${parts[0]}`;
}

function addDays(text, days) {
  const date = new Date(text + "T00:00:00Z");
  date.setUTCDate(date.getUTCDate() + days);
  return date.toISOString().slice(0, 10);
}

function daysBetween(first, second) {
  const oneDay = 24 * 60 * 60 * 1000;
  return Math.round((new Date(second) - new Date(first)) / oneDay);
}

function plural(count, word) {
  return count + " " + word + (count === 1 ? "" : "s");
}

async function getJson(url) {
  const response = await fetch(url);

  if (response.status === 401) {
    window.location.href = "index.php?action=login";
    throw new Error("Unauthorized");
  }

  const data = await response.json();
  if (!response.ok) {
    throw new Error(data.error || "Request failed");
  }
  return data;
}

let newestSearch = 0;

async function loadList(url, showRows, countId) {
  newestSearch++;
  const thisSearch = newestSearch;

  try {
    const data = await getJson(url);
    if (thisSearch === newestSearch) {
      showRows(data);
    }
  } catch (error) {
    setText(countId, "Could not load the list: " + error.message);
  }
}

function addCell(row, text) {
  const cell = document.createElement("td");
  cell.textContent = text;
  row.appendChild(cell);
  return cell;
}

function addBadge(cell, text, color) {
  const badge = document.createElement("span");
  badge.className = "badge " + color;
  badge.textContent = text;
  cell.appendChild(badge);
}

function addHint(cell, text) {
  const hint = document.createElement("div");
  hint.className = "hint";
  hint.textContent = text;
  cell.appendChild(hint);
}

function addEditLink(cell, url) {
  const link = document.createElement("a");
  link.href = url;
  link.className = "btn btn-small";
  link.textContent = "Edit";
  cell.appendChild(link);
}

function addButton(cell, text, color, onClick) {
  const button = document.createElement("button");
  button.type = "button";
  button.className = "btn btn-small " + color;
  button.textContent = text;
  button.addEventListener("click", onClick);
  cell.appendChild(button);
}

function showEmptyRow(tbody, columns, text) {
  const row = document.createElement("tr");
  const cell = addCell(row, text);
  cell.colSpan = columns;
  cell.className = "empty-row";
  tbody.appendChild(row);
}

function openDeleteDialog(id, name, question) {
  const idEl = document.getElementById("deleteId");
  const dialog = document.getElementById("deleteDialog");
  if (idEl) idEl.value = id;
  setText("deleteName", name);
  setText("deleteQuestion", question);
  if (dialog) dialog.className = "overlay show";
}

function closeDeleteDialog() {
  const dialog = document.getElementById("deleteDialog");
  if (dialog) dialog.className = "overlay";
}
