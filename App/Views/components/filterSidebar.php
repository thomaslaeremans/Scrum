<div class="pb-2 rounded">
    <div class="px-2 bg-blue rounded-t">
        <h2 class="text-lg font-semibold mb-2 py-2 text-white">Filters</h2>
    </div>

    <div class="px-2">
        <!-- Categorieën -->
        <div class="mb-4">
            <h3 class="text-sm font-bold mb-2">Categorieën</h3>

            <?php foreach ($categoryTree as $group): ?>
                <?php $parentId = $group['parentCategory']->getId(); ?>
                <div class="mb-2">
                    <!-- Hoofdcategorie -->
                    <label class="flex items-center gap-1 text-sm text-gray-800 block">
                        <input type="checkbox"
                            name="category[]"
                            value="<?= $parentId; ?>"
                            class="form-checkbox text-blue-600 head"
                            data-target="cat-<?= $parentId; ?>" />
                        <?= $group['parentCategory']->getName(); ?>
                        <span class="text-gray-500">(<?= $group['amount']; ?>)</span>
                    </label>

                    <!-- Subcategorieën -->
                    <div id="cat-<?= $parentId; ?>" class="ml-2 mt-1 flex flex-col gap-1 text-sm text-gray-700">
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
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Prijsfilter -->
        <div class="mb-4">
            <h3 class="text-sm font-bold mb-2">Prijs</h3>

            <!-- Inputvelden -->
            <div class="flex justify-between items-center mt-2 gap-2">
                <input type="number" id="price-min-input" name="price_min" min="1" max="1000" value="100"
                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm" />
                <span class="text-gray-500">–</span>
                <input type="number" id="price-max-input" name="price_max" min="1" max="1000" value="900"
                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm" />
            </div>
        </div>

        <!-- Filterknop -->
        <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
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
</script>