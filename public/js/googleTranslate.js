// Google Translate initialization
function googleTranslateElementInit() {
  new google.translate.TranslateElement(
    {
      pageLanguage: "nl",
      includedLanguages: "nl,en,fr,pl",
    },
    "google_translate_element"
  );
}

// Function to programmatically change language with retry logic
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

// Dynamically load Google Translate script
const gtScript = document.createElement("script");
gtScript.type = "text/javascript";
gtScript.src =
  "//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit";
document.head.appendChild(gtScript);
