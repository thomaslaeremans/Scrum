<?php include_once 'App/Views/components/head.php'; ?>

<div class="mt-4">
<h1 class="text-1xl font-bold mb-2 bg-[blue] text-center text-white p-1">Mijn Bestellingen</h1>

<?php if (empty($orders)): ?>
    <p class="text-gray-600">Je hebt nog geen bestellingen geplaatst.</p>
<?php endif; ?>

<?php foreach ($orders as $order): ?>
    <div class="order-block bg-white p-6 rounded-xl shadow  mb-6">
        <span class="border border-blue text-xs p-1 rounded-md"> <?= $order->getStatusName() ?></span>
        <div class="flex justify-between">   
            <div class="font-semibold ">     
                <p class="text-gray-500 text-sm mt-2">
                  <?= $order->getPaymentCode() ?>  |   <?= $order->getOrderDate()->format('d-m-Y H:i') ?>
                </p>
            </div>
            <div class="" >
                <p class="font-semibold text-sm mt-2">Totaal: € </p>   
            </div>    
        </div>

        <hr class="my-2 text-gray-300">

        <?php 
            $orderLines = $order->getOrderLines();
            $index = 0;
        ?>

        <?php foreach ($order->getOrderLines() as $line): 
            $product = $line->getProduct();

            $isHidden = $index >= 2 ? 'hidden-item hidden' : '';
        ?>
            <div class="flex items-center gap-2 py-2 <?= $isHidden ?>">
                  <div class="w-20 flex-none">
                    <img src="">image here
                </div>
                <div class="flex-1">
                    <p class="font-medium"><?= $product->getName() ?></p>
                    <p class="text-xs text-gray-500"><span>Aantal: <?= $line->getQuantityOrdered() ?> stuks</span> | 
                    <span>€<?= number_format($product->getPrice(), 2, ',', '.') ?></span></p>
                    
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
