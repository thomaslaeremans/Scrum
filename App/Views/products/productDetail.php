<?php

$productId = $product->getProductId();
$categoryId = $categoryService->getCategoryByProductId($productId);
$categoryName = $categoryService->getCategoryNameById($categoryId);
include_once('App/Helper/CategoryImages.php');

$imageUrl = $categoryLinks[strtolower($categoryName)] ?? "https://picsum.photos/1200/675";


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title; ?></title>
</head>

<body class="overflow-x-hidden">
    <?php require_once 'App/Views/components/navigatie.php'; ?>
    <div class="container mx-auto mt-4 mb-4 px-2 sm:px-2 lg:px-0 md:px-0">
        <div class="flex flex-col md:flex-row p-2 gap-2 mt-2 flex-wrap">
            <div class="left-side md:flex-1">
                <h1 class="text-h4"> <?= ucfirst(htmlspecialchars($product->getName())) ?></h1><!-- /.text-h1 -->
                <div class="review-star-text flex justify-between">
                    <div class="ratings">
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star"></span>
                        <span class="fa fa-star"></span>
                    </div><!-- /.ratings -->
                    <a class="text-blue underline hover:no-underline" href="#">Bekijk 12 reviews</a>
                </div><!-- /.review-star-text -->
                <img src="<?= htmlspecialchars($imageUrl) ?>" alt="" class="w-full h-a mt-2">
            </div><!-- /.left-side -->

            <div class="right-side md:flex-1 lg:mt-8">
                <div class="flex justify-between flex-wrap gap-1">
                    <p class="text-h4"><?= ucfirst(htmlspecialchars($product->getPrice())) ?> €</p>
                    <?php if ($product->getStock() > 0): ?>
                        <button
                            class="btn text-center p-1.5 py-1 bg-white rounded-lg text-pink border-2 border-pink duration-155">
                            Op voorraad
                        </button>
                    <?php else: ?>
                        <button
                            class="btn text-center p-1.5 py-1 bg-white rounded-lg text-pink border-2 border-pink duration-155">
                            Niet in voorraad
                        </button>
                    <?php endif; ?>

                    <p class="w-full text-dark-grey font-light leading-none">Er zijn nog
                        <?= ucfirst(htmlspecialchars($product->getStock())) ?> artikels beschikbaar in voorraad
                    </p>




                    <div class="product-description leading-none">
                        <?= ucfirst(htmlspecialchars($product->getDescription())) ?>
                    </div><!-- /.product-description -->

                    <div class="add-to-shoppingcard w-full">
                        <form action="detailController.php" method="post"
                            class="w-full flex justify-between md:justify-start md:gap-1">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="productId" value="<?= (int) $product->getProductId() ?>">
                            <input class="border border-gray-300 rounded-lg w-6 h-a sm:w-6 lg:w-6 p-1" type="number"
                                name="productAmount" value="1" min="1" max="<?= $product->getStock() ?>">
                            <div class="div inline-block">
                                <button type="submit"
                                    class="bg-green text-white rounded-xl font-regular p-1 text-sm w-full cursor-pointer 
                             border-2 border-green <?= $product->getStock() <= 0 ? '!cursor-not-allowed !bg-grey !border-grey' : 'hover:bg-white hover:text-green' ?>"
                                    <?= $product->getStock() <= 0 ? 'disabled' : '' ?>>Toevoegen
                                    aan winkelmand</button>
                            </div><!-- /.div -->
                        </form>
                    </div><!-- /.add-to-shoppingcard -->
                </div><!-- /.flex -->
            </div><!-- /.right-side -->

            <div class="reviews w-full lg:mt-4">
                <h1 class="text-h4">
                    Klantbeoordelingen
                </h1><!-- /.text-h4 -->
                <div class="flex flex-col gap-2 lg:flex-row">
                    <div class="review-section p-2 rounded-xl shadow-[0_4px_10px_0_rgba(0,0,0,0.10)] flex flex-col gap-2 ">
                        <div class="review-heading flex justify-between items-center">
                            <div class="ratings">
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                            </div><!-- /.ratings -->
                            <span class="text-xs font-semibold">20 november 2025</span>
                        </div><!-- /.review-heading -->
                        <div class="review-body-text">
                            <p class="text-dark-grey"> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris
                                mollis varius porta. Donec
                                scelerisque gravida felis et consequat. Phasellus et</p>
                        </div><!-- /.review-body-text -->
                        <div class="user-section">
                            <p class="font-semibold">Dummy Name</p>
                            <p class="font-light text-dark-grey">CEO</p>
                        </div><!-- /.user-section -->
                    </div> <!-- review-section -->
                    <div class="review-section p-2 rounded-xl shadow-[0_4px_10px_0_rgba(0,0,0,0.10)] flex flex-col gap-2">
                        <div class="review-heading flex justify-between items-center">
                            <div class="ratings">
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                            </div><!-- /.ratings -->
                            <span class="text-xs font-semibold">20 november 2025</span>
                        </div><!-- /.review-heading -->
                        <div class="rating-body-text">
                            <p class="text-dark-grey"> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris
                                mollis varius porta. Donec
                                scelerisque gravida felis et consequat. Phasellus et</p>
                        </div><!-- /.rating-body-text -->
                        <div class="user-section">
                            <p class="font-semibold">Dummy Name</p>
                            <p class="font-light text-dark-grey">CEO</p>
                        </div><!-- /.user-section -->
                    </div> <!-- review-section -->
                    <div class="review-section p-2 rounded-xl shadow-[0_4px_10px_0_rgba(0,0,0,0.10)] flex flex-col gap-2">
                        <div class="review-heading flex justify-between items-center">
                            <div class="ratings">
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                            </div><!-- /.ratings -->
                            <span class="text-xs font-semibold">20 november 2025</span>
                        </div><!-- /.review-heading -->
                        <div class="review-body-text">
                            <p class="text-dark-grey"> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris
                                mollis varius porta. Donec
                                scelerisque gravida felis et consequat. Phasellus et</p>
                        </div><!-- /.review-body-text -->
                        <div class="user-section">
                            <p class="font-semibold">Dummy Name</p>
                            <p class="font-light text-dark-grey">CEO</p>
                        </div><!-- /.user-section -->
                    </div> <!-- review-section -->
                </div><!-- /.bg-white -->
            </div><!-- reviews -->
        </div>

    </div>
    <?php require_once 'App/Views/components/callToAction.php'; ?>
    <?php require_once 'App/Views/components/footer.php'; ?>

</body>

</html>