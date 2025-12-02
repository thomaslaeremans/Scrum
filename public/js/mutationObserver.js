// MutationObserver to hide dynamically injected Google Translate toolbar
const observer = new MutationObserver((mutations) => {
  mutations.forEach((mutation) => {
    mutation.addedNodes.forEach((node) => {
      if (node.nodeType === 1) {
        // element
        if (
          node.classList.contains("skiptranslate") ||
          node.className.includes("VIpgJd-ZVi9od-ORHb")
        ) {
          node.style.display = "none";
        }
        const iframe = node.querySelector("iframe");
        if (iframe) iframe.style.display = "none";
      }
    });
  });
});

observer.observe(document.body, { childList: true, subtree: true });

// remove extra spacing added by Google Translate
document.body.style.top = "0px";
