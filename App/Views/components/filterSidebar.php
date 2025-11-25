<div class="bg-red-200 p-2 border-r border-gray-200">
    <h2 class="text-lg font-semibold mb-4">Filters</h2>

    <!-- Categorieën -->
    <div class="mb-6">
        <h3 class="text-sm font-bold mb-2">Categorieën</h3>

        <?php foreach ($categoryTree as $group): ?>
            <div class="mb-4">
                <!-- Hoofdcategorie -->
                <label class="flex items-center gap-1 font-medium text-gray-800 block">
                    <input type="checkbox" name="category[]" value="<?= $group['parentCategory']->getId(); ?>" class="form-checkbox text-blue-600" />
                    <?= $group['parentCategory']->getName(); ?>
                    <span class="text-gray-500">(<?= $group['amount']; ?>)</span>
                </label>

                <!-- Subcategorieën -->
                <div class="ml-2 mt-2 flex flex-col gap-1 text-sm text-gray-700">
                    <?php foreach ($group['subcategories'] as $sub): ?>
                        <label class="flex items-center gap-1 block">
                            <input type="checkbox" name="category[]" value="<?= $sub['category']->getId(); ?>" class="form-checkbox text-blue-600" />
                            <?= $sub['category']->getName(); ?>
                            <span class="text-gray-500">(<?= $sub['amount']; ?>)</span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Filterknop -->
    <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
        Filter 2951 resultaten
    </button>
</div>