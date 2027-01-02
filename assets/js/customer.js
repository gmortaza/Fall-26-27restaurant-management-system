
function fieldValue(id) {
  return document.getElementById(id).value.trim();
}
function radioValue(name) {
  const checked = document.querySelector('input[name="' + name + '"]:checked');
  return checked ? checked.value : "";
}
function setText(id, text) {
  document.getElementById(id).textContent = text;
}
function showError(name, message) {
  setText(name + "Error", message);
}
function clearErrors(names) {
  for (const name of names) {
    setText(name + "Error", "");
  }
}
function isLengthBetween(text, min, max) {
  return text.length >= min && text.length <= max;
}
function isWholeNumber(text, min, max) {
  return /^\d+$/.test(text) && Number(text) >= min && Number(text) <= max;
}
function plural(count, word) {
  return count + " " + word + (count === 1 ? "" : "s");
}
async function getJson(url) {
  const response = await fetch(url);
  const data = await response.json();
  if (!response.ok) {
    throw new Error(data.error || "Request failed");
  }
  return data;
}
function addCell(row, text) {
  const cell = document.createElement("td");
  cell.textContent = text;
  row.appendChild(cell);
  return cell;
}
function addButton(cell, text, onClick) {
  const button = document.createElement("button");
  button.type = "button";
  button.textContent = text;
  button.addEventListener("click", onClick);
  cell.appendChild(button);
}


let currentCategory = "";
let menuRequest = 0;

async function loadMenu() {
  const thisRequest = ++menuRequest;
  const url = "api/customer_menu.php?q=" + encodeURIComponent(fieldValue("menuSearch")) +
              "&category=" + encodeURIComponent(currentCategory);
  try {
    const data = await getJson(url);
    if (thisRequest === menuRequest) {
      showMenu(data.foods);
    }
  } catch (error) {
    setText("menuCount", "Could not load the menu: " + error.message);
  }
}

function showMenu(foods) {
  const grid = document.getElementById("menuGrid");
  grid.textContent = "";

  for (const food of foods) {
    const card = document.createElement("div");

    const image = document.createElement("img");
    image.src = "assets/Image/" + (food.image || food.category.toLowerCase() + ".png");
    image.alt = food.name;

    const name = document.createElement("h4");
    name.textContent = food.name;
    const category = document.createElement("small");
    category.textContent = food.category;
    const price = document.createElement("p");
    price.textContent = Number(food.price) + " Tk";

    card.append(image, name, category, price);
    grid.appendChild(card);
  }
  setText("menuCount", foods.length === 0 ? "No food found." : plural(foods.length, "item"));
}


let orderRequest = 0;

async function loadOrders() {
  const thisRequest = ++orderRequest;
  const url = "api/customer_orders.php?q=" + encodeURIComponent(fieldValue("orderSearch"));
  try {
    const data = await getJson(url);
    if (thisRequest === orderRequest) {
      showOrders(data);
    }
  } catch (error) {
    setText("orderCount", "Could not load the orders: " + error.message);
  }
}

function showOrders(answer) {
  const tbody = document.getElementById("ordersTableBody");
  tbody.textContent = "";

  for (const order of answer.orders) {
    const row = document.createElement("tr");
    addCell(row, "O-" + order.id);
    addCell(row, order.food);
    addCell(row, order.quantity);
    addCell(row, order.order_type);
    addCell(row, order.payment_method);
    addCell(row, Number(order.total));
    addCell(row, order.order_date);
    addCell(row, order.status);

    const actions = addCell(row, "");
    if (order.status === "Pending") {
      addButton(actions, "Edit", function () {
        window.location.href = "index.php?action=customer&edit=" + order.id + "#orderForm";
      });
      addButton(actions, "Cancel", function () {
        if (confirm("Cancel order O-" + order.id + "?")) {
          document.getElementById("deleteOrderId").value = order.id;
          document.getElementById("deleteForm").submit();
        }
      });
    } else {
      actions.textContent = "-";
    }
    tbody.appendChild(row);
  }

  if (answer.orders.length === 0) {
    addCell(tbody.insertRow(), "No orders found.").colSpan = 9;
  }
  setText("orderCount", plural(answer.orders.length, "order"));
}


function validateOrder() {
  clearErrors(["food_id", "qty", "order_type", "address", "phone", "payment", "note"]);
  let isValid = true;
  function fail(name, message) {
    showError(name, message);
    isValid = false;
  }

  if (fieldValue("food_id") === "") fail("food_id", "Please select a food item.");
  if (!isWholeNumber(fieldValue("qty"), 1, 20)) fail("qty", "Quantity must be between 1 and 20.");
  if (radioValue("order_type") === "") fail("order_type", "Please choose an order type.");
  if (radioValue("order_type") === "Delivery" && !isLengthBetween(fieldValue("address"), 10, 255)) {
    fail("address", "Delivery address must be 10 to 255 characters.");
  }
  if (!/^01\d{9}$/.test(fieldValue("phone"))) fail("phone", "Enter an 11 digit phone number starting with 01.");
  if (fieldValue("payment") === "") fail("payment", "Please select a payment method.");
  if (fieldValue("note").length > 200) fail("note", "Note can be at most 200 characters.");
  return isValid;
}

function validateTracking() {
  clearErrors(["id"]);
  if (fieldValue("id") === "") {
    showError("id", "Please select an order.");
    return false;
  }
  return true;
}

function validateReservation() {
  clearErrors(["res_name", "res_phone", "res_date", "res_time", "guests", "seating"]);
  let isValid = true;
  function fail(name, message) {
    showError(name, message);
    isValid = false;
  }
  const dateBox = document.getElementById("res_date");
  const date = fieldValue("res_date");
  const time = fieldValue("res_time");

  if (!isLengthBetween(fieldValue("res_name"), 3, 100)) fail("res_name", "Name must be 3 to 100 characters.");
  if (!/^01\d{9}$/.test(fieldValue("res_phone"))) fail("res_phone", "Enter an 11 digit phone number starting with 01.");
  if (date === "" || date < dateBox.min || date > dateBox.max) fail("res_date", "Choose a date from today to 30 days ahead.");
  if (time === "" || time < "11:00" || time > "22:00") fail("res_time", "We are open from 11:00 AM to 10:00 PM.");
  if (!isWholeNumber(fieldValue("guests"), 1, 12)) fail("guests", "Guests must be between 1 and 12.");
  if (fieldValue("seating") === "") fail("seating", "Please select a seating area.");
  return isValid;
}

function cancelReservation(id) {
  if (confirm("Cancel reservation R-" + id + "?")) {
    document.getElementById("cancelId").value = id;
    document.getElementById("cancelForm").submit();
  }
}


if (document.getElementById("menuGrid")) {
  document.getElementById("menuSearch").addEventListener("input", loadMenu);
  document.getElementById("orderSearch").addEventListener("input", loadOrders);

  const tabs = document.querySelectorAll("button.tab");
  for (const tab of tabs) {
    tab.addEventListener("click", function () {
      currentCategory = tab.dataset.category;
      for (const other of tabs) {
        other.classList.toggle("active", other === tab);
      }
      loadMenu();
    });
  }
  loadMenu();
  loadOrders();
}