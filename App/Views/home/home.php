<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title; ?></title>
</head>

<body class="overflow-x-hidden">
    <nav>
        <ul>
            <?php require_once 'App/Views/components/navBarItems.php'; ?>
        </ul>
    </nav>

    <!-- Grid layout -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-6 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start overflow-hidden">

            <!-- Overlay (alleen mobiel/tablet) -->
            <div id="overlay"
                class="fixed inset-0 bg-black/50 hidden lg:hidden z-40 transition-opacity duration-300 ease-in-out"
                onclick="toggleSidebar()"></div>

            <!-- Sidebar -->
            <aside id="sidebar"
                class="fixed top-0 left-0 h-screen w-full sm:w-48 bg-white shadow-md transform -translate-x-full
              transition-transform duration-300 ease-in-out overflow-y-auto z-50
              lg:relative lg:translate-x-0 lg:w-auto lg:col-span-3">
                <?php require_once 'App/Views/components/filterSidebar.php'; ?>
            </aside>

            <!-- Product sectie -->
            <section class="col-span-1 lg:col-span-9 pb-4 w-full max-w-full">
                <button onclick="toggleSidebar()"
                    class="block lg:hidden w-full border border-blue text-blue py-2 rounded hover:bg-blue-700 transition">
                    Filter 2951 resultaten
                </button>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($productList as $product): ?>
                        <?php require_once 'App/Views/components/productCard.php'; ?>
                    <?php endforeach; ?>
                </div>
            </section>

        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const isOpen = !sidebar.classList.contains('-translate-x-full');

            if (isOpen) {
                // Sluiten
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            } else {
                // Openen
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            }
        }
    </script>
</body>

</html>