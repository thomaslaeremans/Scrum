

<?php
// helper with $categoryLinks array
include_once 'App/Helper/CategoryImages.php';
?>


<div class="mt-4">
    

<?php if (empty($orders)): ?>
    <p class="text-gray-600 px-4">Je hebt nog geen bestellingen geplaatst.</p>
<?php endif; ?>

<?php foreach ($orders as $order): ?>
    <div class="order-block bg-white p-6 sm:p-6 rounded-lg shadow  mb-6">
        <h1 class="text-2xl font-semibold mb-4">Mijn Bestellingen</h1>
        <span class="border border-blue text-xs p-1 rounded-md"> <?= $order->getStatusName() ?></span>
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mt-2">   
            <div class="font-semibold ">     
                <p class="text-gray-500 text-sm mt-2">
                  <?= $order->getPaymentCode() ?>  |   <?= $order->getOrderDate()->format('d-m-Y H:i') ?>
                </p>
            </div>
  
        </div>

        <hr class="my-2 text-gray-300">

        <?php 
            $orderLines = $order->getOrderLines();
            $index = 0;
        ?>

        <?php foreach ($order->getOrderLines() as $line): 
            $product = $line->getProduct();

        
    $productId = $product->getProductId(); 
    $categoryId = $categoryService->getCategoryByProductId($productId);
    $categoryName = $categoryService->getCategoryNameById($categoryId);

    
    $key = strtolower($categoryName);
    $imageUrl = $categoryLinks[$key] ?? "https://picsum.photos/1200/675";
            $isHidden = $index >= 2 ? 'hidden-item hidden' : '';
        ?>
        <div class="flex items-center py-2 pr-2 <?= $isHidden ?>">
        <div class="w-12 h-12 flex items-center justify-center">
    <img class="w-full h-full object-cover rounded"
         src="<?= htmlspecialchars($imageUrl) ?>"
         alt="product afbeelding">
</div>

        

            <div class="flex-1 ml-2">
                <p class="font-medium"><?= $product->getName() ?></p>
                <p class="text-xs text-gray-500">
                    <span>Aantal: <?= $line->getQuantityOrdered() ?> stuks</span> |
                    <span>€<?= number_format($product->getPrice(), 2, ',', '.') ?></span>
                </p>
            </div>
        </div>
        <?php 
            $index++;
    endforeach; ?>
                    <!-- Toon meer button als meer dan 2 items-->
                     <?php if (count($orderLines) > 2): ?>
            <div class="text-left mt-2">
                <button class="show-more-btn text-blue-600 text-sm font-light-500 underline underline-offset-1 hover:text-blue-800 transition-colors">
                    Toon meer
                </button>
            </div>
        <?php endif; ?>

    </div>
<?php endforeach; ?>
            
</div>

 <script src="public/js/toonMeerBtn.js"></script>
