function showAdminError(id, message) {
const field = document.getElementById(id);
let span = document.getElementById(id + "_error");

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

function clearAdminErrors(ids) {
  for (const id of ids) {
    const span = document.getElementById(id + "_error");
    if (span) {
      span.textContent = "";
    }
  }
}
function renderRows(table, rows) {
  if (!table || !table.tBodies.length || !Array.isArray(rows)) return;
  const cols = (table.dataset.cols || "").split(",").map(c => c.trim()).filter(Boolean);
  if (!cols.length) return;

  const body = table.tBodies[0];
  body.replaceChildren();

  for (const row of rows) {
    const tr = body.insertRow();
    for (const col of cols) {
      const td = tr.insertCell();
      td.textContent = row[col] ?? "";
    }
  }
}
async function submitAdminForm(form, event) {
  const action = form.dataset.action || "search";
  const isPost = (form.method || "get").toLowerCase() === "post";
  const errorIds = ["search_by", "search_text", "report_type", "from_date", "to_date", "food_name", "category", "price", "stock"];

  clearAdminErrors(errorIds);

  let url = "index.php?action=" + encodeURIComponent(action);
  const options = {};

  if (isPost) {
    options.method = "POST";
    options.body = new FormData(form);
  } else {
    const params = new URLSearchParams(new FormData(form));
    params.set("action", action);
    url = "index.php?" + params.toString();
  }
  try {
    const response = await fetch(url, options);
    const data = await response.json();

    if (data && data.errors && typeof data.errors === "object") {
      if (event) event.preventDefault();
      for (const [id, message] of Object.entries(data.errors)) {
        if (document.getElementById(id)) {
          showAdminError(id, message);
        } else {
          alert(message);
        }
      }
      return;
    }

    const table = form.dataset.table ? document.getElementById(form.dataset.table) : null;
    if (Array.isArray(data)) {
      renderRows(table, data);
    } else if (data && Array.isArray(data.rows)) {
      renderRows(table, data.rows);
    }
    if (data && data.summary && typeof data.summary === "object") {
      for (const [id, value] of Object.entries(data.summary)) {
        const target = document.getElementById(id);
        if (target) target.textContent = value;
      }
    }
    if (isPost) {
      form.reset();
    }
  } catch (err) {
    if (event && action === "search") {
      console.error(err);
    }
  }
}
document.addEventListener("DOMContentLoaded", function () {
  for (const form of document.querySelectorAll("form[data-action]")) {
    form.addEventListener("submit", function (e) {
      if (form.dataset.ajax === "true") {
        e.preventDefault();
        submitAdminForm(form, e);
      }
    });
  }
});
