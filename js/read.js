let students = [];

async function renderTable(search) {
  const tbody = document.querySelector("#student-table tbody");
  tbody.replaceChildren();

  let result;
  try {
    result = await apiRequest("read.php?search=" + encodeURIComponent(search || ""));
  } catch (err) {
    result = { success: false, message: "Could not reach the server" };
  }

  if (!result.success) {
    students = [];
    addMessageRow(tbody, result.message || "Could not load student records. Please try again.");
    return;
  }

  students = result.data;

  if (students.length === 0) {
    addMessageRow(tbody, "No records yet");
    return;
  }

  students.forEach((s) => {
    const tr = document.createElement("tr");

    [s.name, s.course, s.year_level].forEach((value) => {
      const td = document.createElement("td");
      td.textContent = value;
      tr.appendChild(td);
    });

    const actions = document.createElement("td");

    const editBtn = document.createElement("button");
    editBtn.textContent = "Edit";
    editBtn.addEventListener("click", () => startEdit(s.id));

    const deleteBtn = document.createElement("button");
    deleteBtn.textContent = "Delete";
    deleteBtn.className = "delete-btn";
    deleteBtn.addEventListener("click", () => deleteStudent(s.id));

    actions.append(editBtn, deleteBtn);
    tr.appendChild(actions);
    tbody.appendChild(tr);
  });
}

function addMessageRow(tbody, message) {
  const tr = document.createElement("tr");
  const td = document.createElement("td");
  td.colSpan = 4;
  td.textContent = message;
  tr.appendChild(td);
  tbody.appendChild(tr);
}

document.getElementById("search").addEventListener("input", (e) => {
  renderTable(e.target.value.trim());
});

renderTable();