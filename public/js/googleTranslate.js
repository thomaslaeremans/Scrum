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

// Function to programmatically change language
function translatePage(lang) {
  const select = document.querySelector(".goog-te-combo");
  if (select) {
    select.value = lang;
    select.dispatchEvent(new Event("change"));
  }
}

// Load Google Translate script dynamically
const gtScript = document.createElement("script");
gtScript.type = "text/javascript";
gtScript.src =
  "//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit";
document.head.appendChild(gtScript);
