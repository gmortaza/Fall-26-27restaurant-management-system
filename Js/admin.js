let users = [
  { name: "Mortaza", email: "golammortaza@gmail.com", phone: "01795770761", address: "Uttara, Dhaka" },
  { name: "Salma", email: "salma@mail.com", phone: "01733333333", address: "Mirpur, Dhaka" },
  { name: "Arif", email: "arifmd@gmail.com", phone: "01908887812", address: "Kuril, Dhaka" },
  { name: "Akib", email: "mdakib@gmail.com", phone: "01626178312", address: "Kuril, Dhaka" }
];
function showError(id, message) {
  let span = document.getElementById(id + "_error");
  if (span === null) {
    span = document.createElement("span");
    span.id = id + "_error";
    span.style.color = "red";
    document.getElementById(id).parentNode.appendChild(span);
  }
  span.innerHTML = message;
}
function showUsers(list) {
  let rows = "<tr><th>Name</th><th>Email</th><th>Phone</th><th>Address</th></tr>";
  for (let i = 0; i < list.length; i++) {
    rows += "<tr><td>" + list[i].name + "</td><td>" + list[i].email + "</td><td>" +
            list[i].phone + "</td><td>" + list[i].address + "</td></tr>";
  }
  document.getElementById("users_table").innerHTML = rows;
}
function searchUsers() {
  let searchBy = document.getElementById("search_by").value;
  let text = document.getElementById("search_text").value.trim().toLowerCase();
  let isValid = true;

  let oldError = document.getElementById("search_by_error");
  if (oldError !== null) {
    oldError.innerHTML = "";
  }
  if (searchBy === "Select an Option") {
    showError("search_by", "Choose an option.");
    isValid = false;
  }
  if (isValid === false) {
    return false;
  }
  let result = [];
  for (let i = 0; i < users.length; i++) {
    let value = "";
    switch (searchBy) {
      case "Name":
        value = users[i].name;
        break;
      case "Email":
        value = users[i].email;
        break;
      case "Phone":
        value = users[i].phone;
        break;
    }
    if (value.toLowerCase().indexOf(text) !== -1) {
      result.push(users[i]);
    }
  }
  console.log(result);
  showUsers(result);
  return false;
}
window.addEventListener("load", function () {
  showUsers(users);
});
let orders = [
  { id: 101, customer: "Akib", food: "Burger", quantity: 3, total: 350, payment: "Cash On Delivery", status: "Pending", date: "2026-11-01" },
  { id: 102, customer: "Arif", food: "Pizza", quantity: 2, total: 450, payment: "Bkash", status: "Delivered", date: "2026-11-02" },
  { id: 103, customer: "Salma", food: "Pasta", quantity: 2, total: 450, payment: "Bkash", status: "Preparing", date: "2026-11-03" },
  { id: 104, customer: "Mortaza", food: "Soft Drinks", quantity: 2, total: 150, payment: "Cash On Delivery", status: "Ready", date: "2026-11-04" },
  { id: 105, customer: "Nusu", food: "Wings", quantity: 2, total: 220, payment: "Nagad", status: "On the way", date: "2026-11-05" }
];
function showOrders(list) {
  let rows = "<tr><th>ID</th><th>Customer</th><th>Food</th><th>Quantity</th><th>Total</th><th>Payment</th><th>Status</th></tr>";
  for (const o of list) {
    rows += "<tr><td>" + o.id + "</td><td>" + o.customer + "</td><td>" + o.food + "</td><td>" +
            o.quantity + "</td><td>" + o.total + "</td><td>" + o.payment + "</td><td>" + o.status + "</td></tr>";
  }
  document.getElementById("orders_table").innerHTML = rows;
}
function filterOrders() {
  let status = document.getElementById("status").value;
  let date = document.getElementById("order_date").value;

  let payment = "";
  let radios = document.getElementsByName("payment");
  for (let i = 0; i < radios.length; i++) {
    if (radios[i].checked) {
      switch (radios[i].value) {
        case "cod":
          payment = "Cash On Delivery";
          break;
        case "bkash":
          payment = "Bkash";
          break;
        case "nagad":
          payment = "Nagad";
          break;
      }
    }
  }

  let result = [];
  for (let i = 0; i < orders.length; i++) {
    let statusOk = status === "Select a Status" || orders[i].status === status;
    let paymentOk = payment === "" || orders[i].payment === payment;
    let dateOk = date === "" || orders[i].date === date;
    if (statusOk && paymentOk && dateOk) {
      result.push(orders[i]);
    }
  }
  console.log(result);
  showOrders(result);
  return false;
}
window.addEventListener("load", function () {
  showOrders(orders);
});
let prices = {
    "Burger":350, 
    "Pizza": 450, 
    "Pasta": 350, 
    "Soft Drinks": 120 
};
let sales = [
  { date: "2026-11-01", food: "Burger", sold: 2 },
  { date: "2026-11-02", food: "Pizza", sold: 2 },
  { date: "2026-11-02", food: "Burger", sold: 3 },
  { date: "2026-11-03", food: "Pizza", sold: 2 },
  { date: "2026-11-03", food: "Pasta", sold: 3 },
  { date: "2026-11-04", food: "Soft Drinks", sold: 4 }
];
function showError(id, message) {
  let span = document.getElementById(id + "_error");
  if (span === null) {
    span = document.createElement("span");
    span.id = id + "_error";
    span.style.color = "red";
    document.getElementById(id).parentNode.appendChild(span);
  }
  span.innerHTML = message;
}
function clearErrors(ids) {
  for (const id of ids) {
    let span = document.getElementById(id + "_error");
    if (span !== null) {
      span.innerHTML = "";
    }
  }
}
function showReport(fromDate, toDate) {
  let foods = [];
  let sold = [];
  let orderCount = 0;

  for (let i = 0; i < sales.length; i++) {
    if (sales[i].date >= fromDate && sales[i].date <= toDate) {
      orderCount++;
      let index = foods.indexOf(sales[i].food);
      if (index === -1) {
        foods.push(sales[i].food);
        sold.push(sales[i].sold);
      } else {
        sold[index] += sales[i].sold;
      }
    }
  }
  let rows = "<tr><th>Food</th><th>Sold</th><th>Revenue</th></tr>";
  let total = 0;
  let best = "-";
  let bestSold = 0;

  for (let i = 0; i < foods.length; i++) {
    let revenue = sold[i] * prices[foods[i]];
    total += revenue;
    rows += "<tr><td>" + foods[i] + "</td><td>" + sold[i] + "</td><td>" + revenue + "</td></tr>";
    if (sold[i] > bestSold) {
      bestSold = sold[i];
      best = foods[i];
    }
  }
  document.getElementById("sales_table").innerHTML = rows;
  document.getElementById("total_sales").innerHTML = total + " Taka";
  document.getElementById("total_orders").innerHTML = orderCount;
  document.getElementById("best_seller").innerHTML = best;
}
function validateReport() {
  let type = document.getElementById("report_type").value;
  let from = document.getElementById("from_date").value;
  let to = document.getElementById("to_date").value;
  let isValid = true;

  clearErrors(["report_type", "to_date"]);

  if (type === "Select a Type") {
    showError("report_type", "Choose a report type.");
    isValid = false;
  }
  if (to < from) {
    showError("to_date", "To date must be after From date.");
    isValid = false;
  }
  if (isValid === false) {
    return false;
  }

  showReport(from, to);
  return false;
}
window.addEventListener("load", function () {
  showReport("", "9999-12-31");
});
let foods = [
  { name: "Burger", category: "Fast Food", price: 350, stock: 20, available: "yes" },
  { name: "Pizza", category: "Fast Food", price: 450, stock: 15, available: "yes" },
  { name: "Pasta", category: "Fast Food", price: 350, stock: 10, available: "yes" },
  { name: "Soft Drinks", category: "Drinks", price: 120, stock: 5, available: "yes" }
];
function showError(id, message) {
  let span = document.getElementById(id + "_error");
  if (span === null) {
    span = document.createElement("span");
    span.id = id + "_error";
    span.style.color = "red";
    document.getElementById(id).parentNode.appendChild(span);
  }
  span.innerHTML = message;
}
function clearErrors(ids) {
  for (const id of ids) {
    let span = document.getElementById(id + "_error");
    if (span !== null) {
      span.innerHTML = "";
    }
  }
}
function showFoods() {
  let rows = "<tr><th>Food</th><th>Price</th><th>Stock</th></tr>";
  for (let i = 0; i < foods.length; i++) {
    rows += "<tr><td>" + foods[i].name + "</td><td>" + foods[i].price + "</td><td>" + foods[i].stock + "</td></tr>";
  }
  document.getElementById("food_table").innerHTML = rows;
}
function saveFood() {
  let name = document.getElementById("food_name").value.trim();
  let category = document.getElementById("category").value;
  let price = Number(document.getElementById("price").value);
  let stock = Number(document.getElementById("stock").value);
  let available = "yes";
  let isValid = true;

  let radios = document.getElementsByName("available");
  for (let i = 0; i < radios.length; i++) {
    if (radios[i].checked) {
      available = radios[i].value;
    }
  }

  clearErrors(["food_name", "category", "price", "stock"]);

  if (name === "") {
    showError("food_name", "Enter a food name.");
    isValid = false;
  }
  if (category === "Select a Category") {
    showError("category", "Select a category.");
    isValid = false;
  }
  if (price <= 0) {
    showError("price", "Price must be more than 0.");
    isValid = false;
  }
  if (stock < 0) {
    showError("stock", "Stock cannot be negative.");
    isValid = false;
  }
  if (isValid === false) {
    return false;
  }

  let food = { name: name, category: category, price: price, stock: stock, available: available };
  let index = -1;
  for (let i = 0; i < foods.length; i++) {
    if (foods[i].name.toLowerCase() === name.toLowerCase()) {
      index = i;
    }
  }

  if (index === -1) {
    foods.push(food);
  } else {
    foods[index] = food;
  }

  console.log(foods);
  showFoods();
  document.getElementById("food_form").reset();
  return false;
}

window.addEventListener("load", function () {
  showFoods();

});