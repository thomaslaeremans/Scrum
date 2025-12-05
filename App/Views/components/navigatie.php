<nav class="bg-green-secondary shadow sticky top-0 z-60">
    <div class="container mx-auto px-2 sm:px-0">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between py-3">

            <!-- Logo -->
            <div class="flex justify-start mb-2 lg:mb-0">
                <a href="homeController.php" class="flex-shrink-0">
                    <img src="public/img/logo_prularia_transparant.png" alt="Prularia Logo" class="h-4">
                </a>
            </div>

            <!-- Search bar -->
            <div class="w-full mb-2 lg:mb-0 lg:flex-1 lg:mx-4">
                <form action="homeController.php" method="GET" class="w-full">
                    <input type="text" name="keyword" placeholder="Waar ben je naar op zoek?"
                        value="<?= htmlspecialchars($_GET['keyword'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        class="w-full bg-white rounded-lg px-2 py-1 text-base focus:outline-none shadow-sm">
                </form>
            </div>

            <!-- Right Section -->
            <div class="flex w-full md:items-center md:justify-between lg:w-auto">

                <?php if (isset($user)): ?>
                    <p class="mr-4 text-white sm:hidden md:block" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.4);">
                        Welkom, <br> <?= $fullName ?>
                    </p>
                <?php endif; ?>

                <!-- Icons -->
                <div class="flex items-center space-x-4">
                    <?php if (isset($user)): ?>
                        <a href="personalInformationController.php" class="text-white text-2xl"><i
                                class="fa-solid fa-user"></i></a>
                    <?php endif; ?>
                    <a href="#" class="text-white text-2xl"><i class="fa-solid fa-heart"></i></a>
                    <a href="shoppingCardController.php" class="relative text-white text-2xl mr-4">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <?php if (isset($cartService) && $cartService->getTotalItems() !== 0): ?>
                            <span
                                class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-3 h-3 flex items-center justify-center">
                                <?= $cartService->getTotalItems(); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Login / Logout -->
                <div class="flex items-center space-x-2 ml-auto">
                    <?php if ($username): ?>
                        <form action="logoutController.php" method="post">
                            <button type="submit" class="bg-green text-white px-2 py-1 rounded shadow">Logout</button>
                        </form>
                    <?php else: ?>
                        <form action="loginController.php" method="get">
                            <button type="submit" class="bg-green text-white px-2 py-1 rounded shadow">Login</button>
                        </form>
                    <?php endif; ?>

                    <!-- Language Dropdown (Pure JS) -->
                    <div id="languageDropdown" class="relative md:block">
                        <div id="dropdownToggle"
                            class="flex items-center space-x-1 cursor-pointer px-2 py-1 rounded bg-green text-white">
                            <img id="dropdownFlag" src="public/img/flag.png" class="h-3 w-3 rounded-md">
                            <span id="dropdownLabel" class="text-sm">Nederlands</span>
                            <i class="fa-solid fa-chevron-down text-xs opacity-70"></i>
                        </div>
                        <div id="dropdownMenu"
                            class="hidden absolute right-0 mt-2 bg-white rounded-lg shadow w-36 py-1 z-50">
                            <div class="flex items-center px-3 py-2 hover:bg-gray-100 cursor-pointer" data-lang="nl"
                                data-flag="public/img/flag.png">
                                <img class="h-4 w-4 rounded-md" src="public/img/flag.png">
                                <span class="ml-2 text-sm">Nederlands</span>
                            </div>
                            <div class="flex items-center px-3 py-2 hover:bg-gray-100 cursor-pointer" data-lang="en"
                                data-flag="public/img/UKflag.png">
                                <img class="h-4 w-4 rounded-md" src="public/img/UKflag.png">
                                <span class="ml-2 text-sm">English</span>
                            </div>
                            <div class="flex items-center px-3 py-2 hover:bg-gray-100 cursor-pointer" data-lang="fr"
                                data-flag="public/img/france-flag-png-large.png">
                                <img class="h-4 w-4 rounded-md" src="public/img/france-flag-png-large.png">
                                <span class="ml-2 text-sm">Français</span>
                            </div>
                            <div class="flex items-center px-3 py-2 hover:bg-gray-100 cursor-pointer" data-lang="pl"
                                data-flag="public/img/PolenFlag.png">
                                <img class="h-4 w-4 rounded-md" src="public/img/PolenFlag.png">
                                <span class="ml-2 text-sm">Polski</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</nav>