<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">

    <script>
        if (localStorage.getItem('sidebarOpen') === 'true' && window.innerWidth < 1024) {
            document.write('<style>#sidebar{transform:none !important;transition:none !important;}#overlay{display:block !important;}</style>');
        }
    </script>

    <!-- Tailwind CSS -->
    <link href="public/css/tailwind.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/main.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>

    <!-- favicon -->
    <link rel="icon" type="image/png" href="../scrum-202511/public/img/favicon.png">

    <!-- Font Awesome 6 via CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://i.icomoon.io/public/temp/6e448e7c24/UntitledProject/style.css">

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    <!-- Hidden Google Translate container -->
    <div id="google_translate_element" style="display:none;"></div>

    <!-- JS -->
    <script src="public/js/googleTranslate.js" defer></script>
    <script src="public/js/mutationObserver.js" defer></script>
    <script src="public/js/filterSidebar.js" defer></script>
    <script src="public/js/languageDropdown.js" defer></script>
</head>
