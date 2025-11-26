<div class="pb-2 rounded">
    <!-- Titel + sluitknop -->
    <div class="px-2 mb-2 bg-blue rounded-t flex items-center justify-between">
        <h2 class="text-lg font-semibold py-2 text-white">Filters</h2>
        <button onclick="toggleSidebar()"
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
                    <!-- Hoofdcategorie + toggle icoon -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-1 text-sm text-gray-800">
                            <input type="checkbox"
                                name="category[]"
                                value="<?= $parentId; ?>"
                                class="form-checkbox text-blue-600 head"
                                data-target="cat-<?= $parentId; ?>" />
                            <?= $group['parentCategory']->getName(); ?>
                            <span class="text-gray-500">(<?= $group['amount']; ?>)</span>
                        </label>
                        <!-- Toggle icoon -->
                        <button type="button"
                            class="text-gray-600 hover:text-blue-600 transition"
                            onclick="toggleCategory('cat-<?= $parentId; ?>','icon-cat-<?= $parentId; ?>')">
                            <i id="icon-cat-<?= $parentId; ?>" class="fa-solid fa-chevron-down text-gray-400"></i>
                        </button>
                    </div>
                    <hr class="mt-2 border-gray-100">
                    <!-- Subcategorieën (standaard verborgen) -->
                    <div id="cat-<?= $parentId; ?>" class="ml-2 mt-1 flex flex-col gap-1 text-sm text-gray-700 hidden">
                        <?php foreach ($group['subcategories'] as $sub): ?>
                            <?php $subId = $sub['category']->getId(); ?>
                            <div>
                                <label class="flex items-center gap-1 block">
                                    <input type="checkbox"
                                        name="category[]"
                                        value="<?= $subId; ?>"
                                        class="form-checkbox text-blue-600 <?= !empty($sub['subcategories']) ? 'sub' : '' ?>"
                                        <?= !empty($sub['subcategories']) ? 'data-target="subcat-' . $subId . '"' : '' ?> />
                                    <?= $sub['category']->getName(); ?>
                                    <span class="text-gray-500">(<?= $sub['amount']; ?>)</span>
                                </label>

                                <!-- Sub-subcategorieën -->
                                <?php if (!empty($sub['subcategories'])): ?>
                                    <div id="subcat-<?= $subId; ?>" class="ml-2 mt-1 flex flex-col gap-1 text-sm text-gray-600">
                                        <?php foreach ($sub['subcategories'] as $subsub): ?>
                                            <label class="flex items-center gap-1 block">
                                                <input type="checkbox"
                                                    name="category[]"
                                                    value="<?= $subsub['category']->getId(); ?>"
                                                    class="form-checkbox text-blue-600" />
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
            <div class="flex justify-between items-center mt-2 gap-2">
                <input type="number" id="price-min-input" name="price_min" min="1" max="1000" value="100"
                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm" />
                <span class="text-gray-500">–</span>
                <input type="number" id="price-max-input" name="price_max" min="1" max="1000" value="900"
                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm" />
            </div>
        </div>

        <!-- Filterknop -->
        <button class="w-full border border-blue text-blue py-2 rounded hover:bg-blue hover:text-white transition">
            Filter 2951 resultaten
        </button>
    </div>
</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Cascade checkboxes
        function cascadeCheck(selector) {
            document.querySelectorAll(selector).forEach(cb => {
                cb.addEventListener('change', function() {
                    const targetId = this.dataset.target;
                    const container = document.getElementById(targetId);
                    if (container) {
                        container.querySelectorAll('input[type="checkbox"]').forEach(child => {
                            child.checked = this.checked;
                        });
                    }
                });
            });
        }

        cascadeCheck('.head'); // Hoofdcategorie → subcategorieën + sub-subcategorieën
        cascadeCheck('.sub'); // Subcategorie → sub-subcategorieën
    });

    // Toggle expand/inklap
    function toggleCategory(containerId, iconId) {
        const container = document.getElementById(containerId);
        const icon = document.getElementById(iconId);

        if (container.classList.contains('hidden')) {
            container.classList.remove('hidden');
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        } else {
            container.classList.add('hidden');
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        }
    }
</script>