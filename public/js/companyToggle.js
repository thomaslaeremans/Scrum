document.addEventListener("DOMContentLoaded", () => {
  const editButton = document.getElementById("editButton");
  const saveBtnWrapper = document.getElementById("saveBtnWrapper");
  const fields = document.querySelectorAll(".profileField");

  if (!editButton) {
    console.warn("editButton not found");
    return;
  }

  editButton.addEventListener("click", () => {
    fields.forEach((f) => {
      if (f.tagName === "SELECT") {
        f.disabled = !f.disabled;
      } else {
        f.readOnly = !f.readOnly;
        if (f.readOnly) {
          f.classList.add("bg-gray-100", "cursor-not-allowed");
        } else {
          f.classList.remove("bg-gray-100", "cursor-not-allowed");
        }
      }
    });
    saveBtnWrapper.classList.toggle("hidden");
  });

  // Bedrijf uitklappen
  const toggleCompanyBtn = document.getElementById("toggleCompanyBtn");
  const companySection = document.getElementById("companySection");
  const arrow = document.getElementById("arrow");

  if (toggleCompanyBtn) {
    toggleCompanyBtn.addEventListener("click", () => {
      const isOpen = !companySection.classList.contains("hidden");
      companySection.classList.toggle("hidden");
      arrow.textContent = isOpen ? "◀" : "▼";
    });
  }
});
