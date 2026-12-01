// TODO: Member 2 - Create feature

// Member 2: Create feature

// Clears the form and puts it back in "add" mode.
function resetForm() {
  document.getElementById("student-form").reset();
  document.getElementById("student-id").value = "";
  document.getElementById("save-btn").textContent = "Add Student";
  document.getElementById("cancel-btn").hidden = true;
}

// Sends a new student to create.php.
async function addStudent(student) {
  const result = await apiRequest("create.php", "POST", student);

  if (!result.success) {
    alert(result.message || "Could not add student");
    return;
  }

  resetForm();
  renderTable();
}

document.getElementById("student-form").addEventListener("submit", async (event) => {
  event.preventDefault();

  const id = document.getElementById("student-id").value;
  const name = document.getElementById("name").value.trim();
  const course = document.getElementById("course").value.trim();
  const year = parseInt(document.getElementById("year").value, 10);

  // Validate
  if (name === "" || course === "") {
    alert("Name and course must not be blank.");
    return;
  }

  if (Number.isNaN(year) || year < 1 || year > 5) {
    alert("Invalid year level. Please enter a number from 1 to 5.");
    return;
  }

  const data = { name, course, year_level: year };

  // Edit mode: hand over to Member 4 and stop
  if (id !== "") {
    updateStudent(Number(id), data);
    return;
  }

  try {
    await addStudent(data);
  } catch (err) {
    alert("Network error. Please try again.");
  }
});