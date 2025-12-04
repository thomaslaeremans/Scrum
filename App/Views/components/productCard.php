<?php

$productId = $product->getProductId();
$categoryId = $categoryService->getCategoryByProductId($productId);
$categoryName = $categoryService->getCategoryNameById($categoryId);
$categoryLinks = [
    "schoonmaken" => '../scrum-202511/public/img/schoonmaken.jpg',
    "bestek" => '../scrum-202511/public/img/bestek.jpg',
    "borden" => '../scrum-202511/public/img/borden.jpg',
    "koken" => '../scrum-202511/public/img/potten_en_pannen.jpg',
    "opdienen" => '../scrum-202511/public/img/opdienen.jpg',
    "glazen" => '../scrum-202511/public/img/glazen.jpg',
    "tassen" => '../scrum-202511/public/img/tassen.jpg',
    "bewaren" => '../scrum-202511/public/img/bewaardoos.jpg',
    "handgereedschap" => '../scrum-202511/public/img/handgereedschap.jpg',
    "tuinieren" => '../scrum-202511/public/img/tuinieren.jpg',
    "ijzerwaren" => '../scrum-202511/public/img/ijzerwaren.jpg',
    "powertools" => '../scrum-202511/public/img/powertools.jpg',
    "eettafel" => '../scrum-202511/public/img/eettafel.jpg',
    "bijzettafel" => '../scrum-202511/public/img/bijzettafel.jpg',
    "stoel" => '../scrum-202511/public/img/stoel.jpg',
    "kruk" => '../scrum-202511/public/img/kruk.jpg',
    "salontafel" => '../scrum-202511/public/img/salontafel.jpg',
    "sofa" => '../scrum-202511/public/img/sofa.jpg',
    "tv-meubel" => '../scrum-202511/public/img/tv_meubel.jpg',
    "dressoir" => '../scrum-202511/public/img/dresser.jpg',
    "lade-kast" => '../scrum-202511/public/img/ladekast.jpg',
    "wandrek" => '../scrum-202511/public/img/wandrek.jpg',
    "kapstok" => '../scrum-202511/public/img/kapstok.jpg',
    "staande lamp" => '../scrum-202511/public/img/staande_lamp.jpg',
    "hanglamp" => '../scrum-202511/public/img/hanglamp.jpg',
];

$imageUrl = $categoryLinks[strtolower($categoryName)] ?? "https://picsum.photos/1200/675";


?><div class="w-full bg-white shadow-md rounded-md p-2">
    <?php $randomImageId = rand(1, 1000); ?>

    <div class="w-full h-16 overflow-hidden rounded-lg">
        <img src="<?= htmlspecialchars($imageUrl) ?>"
            alt="Product afbeelding"
            class="w-full h-16 object-cover">
    </div>
    <!--Title & heart icon-->
    <div class="flex justify-between mt-2 gap-1">
        <h2 class="text-lg font-medium">
            <?= ucfirst(htmlspecialchars($product->getName())) ?>
        </h2>
        <!-- No priority !!!
                <div class="bg-white rounded-full shadow-lg w-6 h-4 flex items-center justify-center"> <a href="#"><img src="public/img/heart.png" alt="Heart icon" class="w-2"></a>
                </div>-->
    </div>

    <!--Stars & reviews-->
    <!--
<div class="flex gap-2 my-1">
  <div class="flex items-center gap-0.5 cursor-pointer hover:text-yellow-400">
    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
    <i class="fa-regular fa-star"></i>
    <i class="fa-regular fa-star"></i>
  </div>
  <div>
    <p class="text-grey whitespace-nowrap">
      (12 reviews)
      placeholder: later $product->getReviewCount() ?? 0 
    </p>
  </div>
</div>
-->
    <!-- Description -->
    <div>
        <p class="text-gray-300 text-sm">
            <?= htmlspecialchars($product->getDescription() ?? 'Geen beschrijving beschikbaar.') ?>
        </p>
    </div>

    <!-- Stock & price-->
    <div class="flex justify-between mt-1 mb-2.5">
        <?php if ($product->getStock() > 0): ?>
            <span class="text-blue border rounded-md border-solid border-blue p-0.5 text-sm">Op voorraad</span>
        <?php else: ?>
            <span class="text-red-600 border rounded-md border-solid border-red-600 p-0.5">
                Niet op voorraad
            </span>
        <?php endif; ?>
        <span class="text-2xl font-semibold text-pink">
            <?= number_format($product->getPrice(), 2, ',', '.') ?> €
        </span>
    </div>

    <!-- Form POST -> choose amount + add to cart  -->
    <form action="cartController.php" method="post" class="flex justify-between items-center gap-1">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="productId" value="<?= (int) $product->getProductId() ?>">
        <input type="number" name="productAmount" value="1" min="1" max="<?= $product->getStock() ?>"
            class="border border-gray-300 rounded-lg w-6 h-4 sm:w-6 lg:w-6 p-1" <?= $product->getStock() <= 0 ? 'disabled' : '' ?>>
        <button type="submit" class="bg-green text-white rounded font-regular p-1 text-sm w-full cursor-pointer 
hover:bg-white hover:text-green hover:border hover:border-green" <?= $product->getStock() <= 0 ? 'disabled' : '' ?>>Toevoegen
            aan winkelmand</button>
    </form>
</div>
<!--Einde Card 1-->