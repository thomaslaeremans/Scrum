<h1 class="text-2xl font-bold mb-6 bg-[blue]">Mijn Bestellingen</h1>
<button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
  Test Tailwind Button
</button>

<?php if (empty($orders)): ?>
    <p class="text-gray-600">Je hebt nog geen bestellingen geplaatst.</p>
<?php endif; ?>

<?php foreach ($orders as $order): ?>
    <div class="bg-white p-6 rounded-xl shadow border mb-6">
        <div class="flex justify-between">
            <div>
                <h2 class="font-semibold text-lg">Bestelling #<?= $order->getOrderId() ?></h2>
                <p class="text-gray-500 text-sm">
                    <?= $order->getOrderDate()->format('d-m-Y H:i') ?>
                </p>
            </div>
            <div class="font-bold">
                Status: <?= $order->getOrderStatusId() ?>
            </div>
        </div>

        <hr class="my-4">

        <?php foreach ($order->getOrderLines() as $line): 
            $product = $line->getProduct();
        ?>
            <div class="flex items-center gap-4 py-2 border-b">

                <div class="flex-1">
                    <p class="font-medium"><?= $product->getName() ?></p>
                    <p>Aantal: <?= $line->getQuantityOrdered() ?></p>
                    <p>Prijs: €<?= number_format($product->getPrice(), 2, ',', '.') ?></p>
                </div>

            </div>
        <?php endforeach; ?>

    </div>
<?php endforeach; ?>
