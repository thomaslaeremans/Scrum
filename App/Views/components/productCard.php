<?php

$productId = $product->getProductId();
$categoryId = $categoryService->getCategoryByProductId($productId);
$categoryName = $categoryService->getCategoryNameById($categoryId);
include_once('App/Helper/CategoryImages.php');

$imageUrl = $categoryLinks[strtolower($categoryName)] ?? "https://picsum.photos/1200/675";


?><div class="w-full bg-white shadow-md rounded-md p-2">
    <?php $randomImageId = rand(1, 1000); ?>
    <a href="./productDetailController.php?id=<?= htmlspecialchars($product->getProductId()) ?>" target="_blank" rel="noopener noreferrer">
        <!--Image product-->
        <div class="w-full">
            <img src="https://picsum.photos/1200/675?random=<?= $randomImageId ?>" srcset="
                    https://picsum.photos/400/250?random=<?= $randomImageId ?> 400w,
                    https://picsum.photos/800/450?random=<?= $randomImageId ?> 800w,
                    https://picsum.photos/1200/675?random=<?= $randomImageId ?> 1200w
                " sizes="(max-width: 640px) 400px,
                       (max-width: 1024px) 800px,
                       1200px" alt="Product afbeelding" class="w-full h-auto rounded-lg">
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
    </a>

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