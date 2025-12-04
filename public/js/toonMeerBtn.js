
//for the button toon meer
document.addEventListener("DOMContentLoaded", function () {
  const buttons = document.querySelectorAll(".show-more-btn");

  buttons.forEach((button) => {
    button.addEventListener("click", function () {
      const orderBlock = this.closest(".order-block");
      const hiddenItems = orderBlock.querySelectorAll(".hidden-item");

      const isHidden = Array.from(hiddenItems).some((item) =>
        item.classList.contains("hidden")
      );

      if (isHidden) {
        hiddenItems.forEach((item) => item.classList.remove("hidden"));
        this.innerHTML = "Toon minder ";
      } else {
        hiddenItems.forEach((item) => item.classList.add("hidden"));
        this.innerHTML = "Toon meer ";
      }
    });
  });
});
