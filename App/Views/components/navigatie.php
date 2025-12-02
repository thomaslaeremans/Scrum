<!-- Main header/Navigation -->
<nav class="bg-[#ABD7A8] shadow sticky top-0 z-60 md:z-50 sm:z-50">
    <div class="container mx-auto">
        <div class="w-full mx-0 px-0">

            <!-- Mobile View -->
            <div class="md:hidden px-2 py-2">
                <div class="flex justify-between items-center mb-2">
                    <a href="homeController.php" title="Prularia">
                        <img src="public/img/logo_prularia_transparant.png" alt="Prularia-logo" class="h-5">
                    </a>

                    <!-- Language Dropdown -->
                    <div x-data="{
                        open: false,
                        selectedLang: 'nl',
                        languages: {
                            nl: 'public/img/flag.png',
                            en: 'public/img/UKflag.png',
                            fr: 'public/img/france-flag-png-large.png',
                            pl: 'public/img/PolenFlag.png'
                        },
                        init() {
                            const checkLang = () => {
                                const select = document.querySelector('.goog-te-combo');
                                if (select && select.value && this.languages[select.value]) {
                                    this.selectedLang = select.value;
                                } else {
                                    setTimeout(checkLang, 100);
                                }
                            };
                            checkLang();
                        },
                        selectLanguage(code) {
                            this.selectedLang = code;
                            translatePage(code);
                            this.open = false;
                        }
                    }" x-init="init()" class="relative">

                        <!-- Trigger (flag only, 50% smaller) -->
                        <div @click="open = !open" class="flex items-center cursor-pointer px-1 py-1 rounded">
                            <img :src="languages[selectedLang]" class="h-3 w-3 rounded-lg" :alt="selectedLang">
                        </div>

                        <!-- Dropdown Menu (green, 50% smaller) -->
                        <div x-show="open" @click.away="open = false" x-transition
                            class="absolute right-0 mt-2 w-10 bg-[#ABD7A8] rounded-lg shadow-lg py-1 z-50">
                            <template x-for="(flag, code) in languages" :key="code">
                                <div class="flex items-center justify-center px-1 py-1 cursor-pointer rounded hover:bg-green-700"
                                    @click="selectLanguage(code)">
                                    <img :src="flag" class="h-3 w-3 rounded-lg" :alt="code">
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="flex items-center bg-white rounded px-4 py-1 shadow-sm mb-2">
                    <input type="text" placeholder="Waar ben je naar op zoek?"
                        class="flex-grow px-2 py-1 pl-1 pr-3 text-sm focus:outline-none">
                    <img src="public/img/magnifying-glass.svg" class="h-3 w-3" alt="Search">
                </div>

                <!-- Favorites / Cart / Login -->
                <div class="flex justify-between items-center mb-1">
                    <div class="flex items-center space-x-3">
                        <img src="public/img/heart.svg" class="h-3 w-3" alt="Favorites">
                        <a href="shoppingCardController.php" class="text-white border-r border-white pr-4">
                            <img src="public/img/shopping_cart.svg" class="h-3 w-3" alt="Shopping Cart"></a>
                    </div>

                    <?php if ($username): ?>
                        <form action="logoutController.php" method="post">
                            <button type="submit" class="bg-green text-white text-sm font-sm px-2 py-1 rounded-lg shadow">
                                Logout
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="loginController.php"
                            class="bg-green text-white text-sm font-sm px-2 py-1 rounded-lg shadow">
                            Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tablet View -->
            <div class="hidden md:flex lg:hidden md:flex-col py-3">
                <div class="flex justify-between items-center mb-2">
                    <a href="homeController.php" title="Prularia">
                        <img src="public/img/logo_prularia_transparant.png" alt="Prularia Logo" class="h-7">
                    </a>

                    <!-- Language Dropdown -->
                    <div x-data="{
                        open: false,
                        selectedLang: 'nl',
                        languages: {
                            nl: 'public/img/flag.png',
                            en: 'public/img/UKflag.png',
                            fr: 'public/img/france-flag-png-large.png',
                            pl: 'public/img/PolenFlag.png'
                        },
                        init() {
                            const checkLang = () => {
                                const select = document.querySelector('.goog-te-combo');
                                if (select && select.value && this.languages[select.value]) {
                                    this.selectedLang = select.value;
                                } else {
                                    setTimeout(checkLang, 100);
                                }
                            };
                            checkLang();
                        },
                        selectLanguage(code) {
                            this.selectedLang = code;
                            translatePage(code);
                            this.open = false;
                        }
                    }" x-init="init()" class="relative">

                        <!-- Trigger (flag only, 50% smaller) -->
                        <div @click="open = !open" class="flex items-center cursor-pointer px-1 py-1 rounded">
                            <img :src="languages[selectedLang]" class="h-3.5 w-3.5 rounded-lg" :alt="selectedLang">
                        </div>

                        <!-- Dropdown Menu (green, 50% smaller) -->
                        <div x-show="open" @click.away="open = false" x-transition
                            class="absolute right-0 mt-2 w-12 bg-[#ABD7A8] rounded-lg shadow-lg py-1 z-50">
                            <template x-for="(flag, code) in languages" :key="code">
                                <div class="flex items-center justify-center px-1 py-1 cursor-pointer rounded hover:bg-green-700"
                                    @click="selectLanguage(code)">
                                    <img :src="flag" class="h-3.5 w-3.5 rounded-lg" :alt="code">
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex-1 mx-2">
                        <div class="relative w-full">
                            <form action="homeController.php" method="GET">
                                <input type="text"
                                    name="keyword"
                                    placeholder="Waar ben je naar op zoek?"
                                    value="<?= htmlspecialchars($_GET['keyword'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                    class="w-full bg-white rounded-lg px-4 py-1.5 pl-5 pr-5 text-lg focus:outline-none shadow-sm">
                                <button type="submit"></button>
                            </form>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <a href="#" class="text-white">
                            <img src="public/img/heart.svg" class="h-4 w-4" alt="Favorites">
                        </a>
                        <a href="shoppingCardController.php" class="text-white">
                            <img src="public/img/shopping_cart.svg" class="h-4 w-4" alt="Shopping Cart">
                        </a>

                        <?php if ($username): ?>
                            <form action="logoutController.php" method="post">
                                <button type="submit"
                                    class="bg-green text-white text-md font-medium px-2 py-1 rounded-lg shadow">
                                    Logout
                                </button>
                            </form>
                        <?php else: ?>
                            <a href="loginController.php"
                                class="bg-green text-white text-md font-medium px-2 py-1 rounded-lg shadow">
                                Login
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Desktop View -->
            <div class="hidden lg:flex lg:justify-between lg:items-center py-5">
                <div class="flex items-center">
                    <a href="homeController.php" title="Prularia" class="mr-8">
                        <img src="public/img/logo_prularia_transparant.png" alt="Prularia Logo" class="h-7">
                    </a>
                </div>

                <div class="flex-1 mx-5">
                    <div class="relative w-full">
                        <form action="homeController.php" method="GET">
                            <input type="text"
                                name="keyword"
                                placeholder="Waar ben je naar op zoek?"
                                value="<?= htmlspecialchars($_GET['keyword'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                class="w-full bg-white rounded-lg px-4 py-1.5 pl-5 pr-5 text-lg focus:outline-none shadow-sm">
                            <button type="submit"></button>
                        </form>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="#" class="text-white">
                        <img src="public/img/heart.svg" class="h-4 w-4" alt="Favorites">
                    </a>
                    <a href="shoppingCardController.php" class="text-white border-r border-white pr-4">
                        <img src="public/img/shopping_cart.svg" class="h-4 w-4" alt="Shopping Cart">
                    </a>

                    <?php if ($username): ?>
                        <form action="logoutController.php" method="post">
                            <div class="flex items-center space-x-3">
                                <span class="text-white text-sm">Welkom,<br><strong>Naam</strong></span>
                                <button type="submit"
                                    class="bg-green text-white text-lg font-medium px-2 py-1.5 rounded-lg shadow">
                                    Logout
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <a href="loginController.php"
                            class="bg-green text-white text-lg font-medium px-2 py-1.5 rounded-lg shadow">
                            Login
                        </a>
                    <?php endif; ?>

                    <!-- Desktop Language Dropdown (full names) -->
                    <div x-data="{
                        open: false,
                        selectedLang: 'nl',
                        languages: {
                            nl: { flag: 'public/img/flag.png', label: 'Nederlands', short: 'NL' },
                            en: { flag: 'public/img/UKflag.png', label: 'English', short: 'EN' },
                            fr: { flag: 'public/img/france-flag-png-large.png', label: 'Français', short: 'FR' },
                            pl: { flag: 'public/img/PolenFlag.png', label: 'Polski', short: 'PL' }
                        },
                        init() {
                            const checkLang = () => {
                                const select = document.querySelector('.goog-te-combo');
                                if (select && select.value && this.languages[select.value]) {
                                    this.selectedLang = select.value;
                                } else {
                                    setTimeout(checkLang, 100);
                                }
                            };
                            checkLang();
                        },
                        selectLanguage(code) {
                            this.selectedLang = code;
                            translatePage(code);
                            this.open = false;
                        }
                    }" x-init="init()" class="relative">

                        <div @click="open = !open"
                            class="flex items-center space-x-2 cursor-pointer px-2 py-1 rounded bg-green">
                            <img :src="languages[selectedLang].flag" class="h-4 w-4 rounded-lg" :alt="selectedLang">
                            <span translate="no" class="text-white text-sm font-medium"
                                x-text="languages[selectedLang].label"></span>
                            <svg class="h-2 w-2 opacity-50 text-white" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <div x-show="open" @click.away="open = false" x-transition
                            class="absolute right-0 mt-2 w-36 bg-white rounded-lg shadow-lg py-1 z-50">
                            <template x-for="(data, code) in languages" :key="code">
                                <div class="flex items-center space-x-2 px-3 py-2 cursor-pointer hover:bg-gray-100 rounded"
                                    @click="selectLanguage(code)">
                                    <img :src="data.flag" class="h-4 w-4 rounded-lg" :alt="code">
                                    <span translate="no" class="text-sm font-medium" x-text="data.label"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</nav>