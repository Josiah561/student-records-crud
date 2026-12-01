// Member 4: Update feature

// Reset edit state even if resetForm() is missing or omits hidden inputs and buttons.
function clearEditMode() {
  if (typeof resetForm === "function") {
    resetForm();
  } else {
    document.getElementById("student-form").reset();
  }
  document.getElementById("student-id").value = "";
  document.getElementById("save-btn").textContent = "Add Student";
  document.getElementById("cancel-btn").hidden = true;
}

function startEdit(id) {
  if (typeof students === "undefined" || !Array.isArray(students)) return;
  const student = students.find((s) => String(s.id) === String(id));
  if (!student) return;

  document.getElementById("student-id").value = student.id;
  document.getElementById("name").value = student.name ?? "";
  document.getElementById("course").value = student.course ?? "";
  document.getElementById("year").value = student.year_level ?? student.year ?? "";
  document.getElementById("save-btn").textContent = "Update Student";
  document.getElementById("cancel-btn").hidden = false;
}

function validateUpdateInput(id, data) {
  if (id === undefined || id === null || (typeof id === "string" && id.trim() === "")) {
    return { error: "Student ID is required." };
  }
  const studentId = typeof id === "boolean" ? NaN : Number(id);
  if (!Number.isInteger(studentId) || studentId <= 0) {
    return { error: "Student ID must be a positive whole number." };
  }

  if (data?.name === undefined || data?.name === null) {
    return { error: "Name is required." };
  }
  if (typeof data.name !== "string") {
    return { error: "Name must be text." };
  }
  const name = data.name.trim();
  if (name === "") {
    return { error: "Name cannot be blank." };
  }
  if (name.length > 100) {
    return { error: "Name cannot exceed 100 characters." };
  }

  if (data?.course === undefined || data?.course === null) {
    return { error: "Course is required." };
  }
  if (typeof data.course !== "string") {
    return { error: "Course must be text." };
  }
  const course = data.course.trim();
  if (course === "") {
    return { error: "Course cannot be blank." };
  }
  if (course.length > 50) {
    return { error: "Course cannot exceed 50 characters." };
  }

  const rawYear = data?.year_level ?? data?.year;
  if (rawYear === undefined || rawYear === null || (typeof rawYear === "string" && rawYear.trim() === "")) {
    return { error: "Year level is required." };
  }
  const yearLevel = typeof rawYear === "boolean" ? NaN : Number(rawYear);
  if (!Number.isInteger(yearLevel)) {
    return { error: "Year level must be a whole number." };
  }
  if (yearLevel < 1 || yearLevel > 5) {
    return { error: "Year level must be between 1 and 5." };
  }

  return { payload: { id: studentId, name, course, year_level: yearLevel } };
}

async function updateStudent(id, data) {
  const { payload, error } = validateUpdateInput(id, data);
  if (error) {
    alert(error);
    return { success: false, message: error };
  }

  let result;
  try {
    result = await apiRequest("update.php", "PUT", payload);
  } catch (err) {
    const fallback = { success: false, message: "Could not update student." };
    alert(fallback.message);
    return fallback;
  }

  if (!result || !result.success) {
    alert(result?.message || "Failed to update student.");
    return result;
  }

  clearEditMode();
  if (typeof renderTable === "function") {
    await renderTable();
  }
  return result;
}

document.getElementById("cancel-btn").addEventListener("click", clearEditMode);
