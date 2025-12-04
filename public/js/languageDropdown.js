(function () {
  const toggle = document.getElementById("dropdownToggle");
  const menu = document.getElementById("dropdownMenu");
  const flagImg = document.getElementById("dropdownFlag");
  const labelSpan = document.getElementById("dropdownLabel");

  const languages = {
    nl: { flag: "public/img/flag.png", label: "Nederlands" },
    en: { flag: "public/img/UKflag.png", label: "English" },
    fr: { flag: "public/img/france-flag-png-large.png", label: "Français" },
    pl: { flag: "public/img/PolenFlag.png", label: "Polski" },
  };

  // Load saved language
  let selectedLang = localStorage.getItem("selectedLang") || "nl";
  flagImg.src = languages[selectedLang].flag;
  labelSpan.textContent = languages[selectedLang].label;

  // Toggle menu
  toggle.addEventListener("click", () => {
    menu.classList.toggle("hidden");
  });

  // Close when clicking outside
  document.addEventListener("click", (e) => {
    if (!toggle.contains(e.target) && !menu.contains(e.target)) {
      menu.classList.add("hidden");
    }
  });

  // Function to translate page with retry
  function translatePage(lang) {
    function tryTranslate(retries = 10, delay = 200) {
      const select = document.querySelector(".goog-te-combo");
      if (select) {
        select.value = lang;
        select.dispatchEvent(new Event("change"));
      } else if (retries > 0) {
        setTimeout(() => tryTranslate(retries - 1, delay), delay);
      }
    }
    tryTranslate();
  }

  // Click on a language
  menu.querySelectorAll("div[data-lang]").forEach((item) => {
    item.addEventListener("click", () => {
      const code = item.getAttribute("data-lang");
      selectedLang = code;
      localStorage.setItem("selectedLang", code);

      flagImg.src = languages[code].flag;
      labelSpan.textContent = languages[code].label;

      // Always translate via Google Translate
      translatePage(code);

      menu.classList.add("hidden");
    });
  });

  // Apply language on load
  translatePage(selectedLang);
})();
