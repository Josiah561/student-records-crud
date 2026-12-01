// Baniago: Delete feature
async function deleteStudent(id) {
  if (!confirm("Delete this student?")) return;

  try {
    const result = await apiRequest("delete.php", "DELETE", { id });

    if (!result.success) {
      alert(result.message);
    } else if (document.getElementById("student-id").value === String(id)) {
      // The deleted student was being edited, so clear the form
      resetForm();
    }
  } catch (error) {
    console.error(error);
    alert("Could not delete the student. Please try again.");
    return;
  }

  // Refresh the table and keep the current search
  await renderTable(document.getElementById("search").value.trim());
}
