<?php
// In je homeController.php of bovenaan de view:
$selectedCategorie = $_GET['category'] ?? [];
$priceMin = $_GET['price_min'] ?? null;
$priceMax = $_GET['price_max'] ?? null;
?>

<form method="GET" action="" class="pb-2 rounded" id="filterForm">
    <!-- Titel + sluitknop -->
    <div class="px-2 mb-2 bg-blue rounded-t flex items-center justify-between">
        <h2 class="text-lg font-semibold py-2 text-white">Filters</h2>
        <button type="button" onclick="toggleSidebar()"
            class="block lg:hidden text-white hover:text-gray-200 transition">
            <i class="fa-regular fa-circle-xmark text-xl"></i>
        </button>
    </div>

    <div class="px-2">
        <!-- Categorieën -->
        <div class="mb-4">
            <h3 class="text-sm font-bold mb-2">Categorieën</h3>

            <?php foreach ($categoryTree as $group): ?>
                <?php $parentId = $group['parentCategory']->getId(); ?>
                <div class="mb-2">
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-1 text-sm text-gray-800">
                            <input type="checkbox"
                                name="category[]"
                                value="<?= $parentId; ?>"
                                class="form-checkbox text-blue-600 head"
                                data-target="cat-<?= $parentId; ?>"
                                <?= in_array($parentId, $selectedCategorie) ? 'checked' : ''; ?> />
                            <?= $group['parentCategory']->getName(); ?>
                            <span class="text-gray-500">(<?= $group['amount']; ?>)</span>
                        </label>
                        <button type="button"
                            class="text-gray-600 hover:text-blue-600 transition"
                            onclick="toggleCategory('cat-<?= $parentId; ?>','icon-cat-<?= $parentId; ?>')">
                            <i id="icon-cat-<?= $parentId; ?>" class="fa-solid fa-chevron-down text-gray-400"></i>
                        </button>
                    </div>
                    <hr class="mt-2 border-gray-100">

                    <!-- Subcategorieën -->
                    <div id="cat-<?= $parentId; ?>" class="ml-2 mt-1 flex flex-col gap-1 text-sm text-gray-700 hidden">
                        <?php foreach ($group['subcategories'] as $sub): ?>
                            <?php $subId = $sub['category']->getId(); ?>
                            <div>
                                <label class="flex items-center gap-1 block">
                                    <input type="checkbox"
                                        name="category[]"
                                        value="<?= $subId; ?>"
                                        class="form-checkbox text-blue-600 <?= !empty($sub['subcategories']) ? 'sub' : '' ?>"
                                        <?= in_array($subId, $selectedCategorie) ? 'checked' : ''; ?>
                                        <?= !empty($sub['subcategories']) ? 'data-target="subcat-' . $subId . '"' : '' ?> />
                                    <?= $sub['category']->getName(); ?>
                                    <span class="text-gray-500">(<?= $sub['amount']; ?>)</span>
                                </label>

                                <?php if (!empty($sub['subcategories'])): ?>
                                    <div id="subcat-<?= $subId; ?>" class="ml-2 mt-1 flex flex-col gap-1 text-sm text-gray-600">
                                        <?php foreach ($sub['subcategories'] as $subsub): ?>
                                            <?php $subsubId = $subsub['category']->getId(); ?>
                                            <label class="flex items-center gap-1 block">
                                                <input type="checkbox"
                                                    name="category[]"
                                                    value="<?= $subsubId; ?>"
                                                    class="form-checkbox text-blue-600"
                                                    <?= in_array($subsubId, $selectedCategorie) ? 'checked' : ''; ?> />
                                                <?= $subsub['category']->getName(); ?>
                                                <span class="text-gray-500">(<?= $subsub['amount']; ?>)</span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <hr class="mt-2 border-gray-100">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Prijsfilter -->
        <div class="mb-4">
            <h3 class="text-sm font-bold mb-2">Prijs</h3>

            <!-- Inputvelden -->
            <div class="flex justify-between items-center gap-2">
                <input type="number" id="price-min-input" name="price_min"
                    step="0.01"
                    min="<?= $range['min'] ?>" max="<?= $range['max'] ?>"
                    value="<?= htmlspecialchars($_GET['price_min'] ?? $range['min']) ?>"
                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm" />

                <span class="text-gray-500">–</span>

                <input type="number" id="price-max-input" name="price_max"
                    step="0.01"
                    min="<?= $range['min'] ?>" max="<?= $range['max'] ?>"
                    value="<?= htmlspecialchars($_GET['price_max'] ?? $range['max']) ?>"
                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm" />
            </div>
        </div>

        <!-- Filterknop alleen zichtbaar op mobile -->
        <button type="submit" id="filterSubmitBtn"
            class="w-full border border-blue text-blue py-2 rounded hover:bg-blue hover:text-white transition block lg:hidden">
            Filter resultaten
        </button>
        <input type="hidden" name="keyword" value="<?= htmlspecialchars($_GET['keyword'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    </div>
</form>