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

async function updateStudent(id, data) {
  const payload = {
    id: Number(id),
    name: data?.name,
    course: data?.course,
    year_level: data?.year_level ?? data?.year,
  };

  let result;
  try {
    result = await apiRequest("update.php", "PUT", payload);
  } catch (error) {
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
