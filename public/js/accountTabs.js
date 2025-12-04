document.addEventListener("DOMContentLoaded", () => {
  const tabButtons = document.querySelectorAll(".tab-btn");
  const panels = document.querySelectorAll(".tab-panel");

  tabButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const tabName = btn.dataset.tab;

      // Remove active state from all
      tabButtons.forEach((b) =>
        b.classList.remove("active-tab", "border-l-indigo-500")
      );

      // Activate clicked tab
      btn.classList.add("active-tab", "border-l-indigo-500");

      // Switch panels
      panels.forEach((p) => p.classList.add("hidden"));
      document.getElementById(`panel-${tabName}`).classList.remove("hidden");
    });
  });
});
