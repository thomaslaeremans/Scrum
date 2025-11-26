<!-- Card 1-->
<div class="w-full bg-white shadow-2xl rounded-lg p-3">

    <!--Image product-->
    <div class="w-full">
        <img src="https://dummyimage.com/250x150" alt="Product afbeelding" class="w-full h-auto">
    </div>

    <!--Title & heart icon-->
    <div class="flex justify-between mt-3 gap-1">
        <h2 class="text-lg font-bold">
             <?= htmlspecialchars($product->getName()) ?>
        </h2>
        <!-- No priority !!!
                <div class="bg-white rounded-full shadow-lg w-6 h-4 flex items-center justify-center"> <a href="#"><img src="public/img/heart.png" alt="Heart icon" class="w-2"></a>
                </div>-->
    </div>

    <!--Stars & reviews-->

    <div class="flex gap-2 my-1">

        <div class="flex items-center gap-0.5 cursor-pointer hover:text-yellow-400">
            <!--Yellow stars-->
            <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
            <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
            <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
            <!--Empty stars -->
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
        </div>

        <div>
            <p class="text-grey whitespace-nowrap">
                (12 reviews)
                // Doen we later --> $product->getReviewCount() ?? 0 
            </p>
        </div>
    </div>

    <!-- Description -->
    <div>
        <p class="text-grey">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eligendi cupiditate cum obcaecati voluptas nam nostrum consectetur?</p>
    </div>

    <!-- Stock & price-->
    <div class="flex justify-between mt-1 mb-2.5">
         <?php if ($product->getStock() > 0): ?>
        <span class="text-blue border rounded-md border-solid border-blue p-0.5">Op voorraad</span>
        <?php else: ?>
           <span class="text-red-600 border rounded-md border-solid border-red-600 p-0.5">
                Niet op voorraad
            </span>
        <?php endif; ?>
        <span class="text-3xl font-semibold text-pink">
              <?= number_format($product->getPrice(), 2, ',', '.') ?> €
        </span>
    </div>

    <!-- Form POST -> choose amount + add to cart  -->
    <form action="#" method="post" class="flex justify-between items-center gap-1">
        <input type="hidden" name="productId" value="<?= (int) $product->getProductId() ?>">
        <input type="number" name="productAmount" value="1" min="1" class="border border-gray rounded-lg w-9 sm:w-8 lg:w-6 p-1">
        <button type="submit" class="bg-green text-white rounded font-medium p-1">Toevoegen aan winkelmand</button>
    </form>
</div>
<!--Einde Card 1-->