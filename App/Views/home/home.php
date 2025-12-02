<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title; ?></title>
</head>

<body class="overflow-x-hidden">

    <?php require_once 'App/Views/components/navigatie.php'; ?>



    <!-- Grid layout -->
    <div class="container mx-auto mt-4 mb-4 px-2 sm:px-2 lg:px-0 md:px-0">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

            <!-- Overlay (alleen mobiel/tablet) -->
            <div id="overlay"
                class="fixed inset-0 bg-black/50 hidden lg:hidden z-50 transition-opacity duration-300 ease-in-out"
                onclick="toggleSidebar()"></div>

            <!-- Sidebar -->
            <aside id="sidebar"
                class="fixed top-0 left-0 h-screen w-full sm:w-48 bg-white shadow-md no-transition transform -translate-x-full
  transition-transform duration-300 ease-in-out overflow-y-auto z-50 lg:relative lg:translate-x-0 lg:w-auto lg:col-span-3 lg:h-auto lg:z-10 sm: z-60">
                <?php require_once 'App/Views/components/filterSidebar.php'; ?>
            </aside>

            <!-- Product sectie -->
            <section class="col-span-1 lg:col-span-9 pb-2 w-full max-w-full">
                <button onclick="toggleSidebar()"
                    class="block lg:hidden w-full border border-blue mb-2 text-blue py-2 rounded hover:bg-blue-700 transition">
                    Filter resultaten
                </button>
                <?php if (!empty($activeFilters) && !empty($productList)): ?>
                    <div class="mb-2 p-2 bg-gray-100 rounded text-sm text-gray-700">
                        Resultaten voor <?= implode(' • ', $activeFilters); ?> • <a href="homeController.php" class="text-blue underline"> Reset filters</a>
                    </div>
                <?php endif; ?>
                <?php if (!empty($productList)): ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                        <?php foreach ($productList as $product): ?>
                            <?php require 'App/Views/components/productCard.php'; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="p-6 bg-gray-100 rounded text-center text-gray-600">
                        <p class="text-lg font-semibold">Geen producten gevonden</p>
                        <p class="text-sm">Pas je filters aan of reset ze om meer resultaten te zien.</p><br>
                        <a href="homeController.php" class="text-blue underline">Reset filters</a>
                    </div>
                <?php endif; ?>

            </section>

        </div>

    </div>
    </div>
    <?php require_once 'App/Views/components/callToAction.php'; ?>
    <?php require_once 'App/Views/components/footer.php'; ?>

</body>

</html>