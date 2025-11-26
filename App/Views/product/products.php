<div class="bg-white py-5 pr-10 pl-3">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">

        <!-- Card 1-->
        <div class="card w-full bg-white shadow-2xl rounded-lg p-3">

            <!--Image product-->
            <div class="w-full">
                <img src="https://dummyimage.com/250x150" alt="Product afbeelding" class="w-full h-auto">
            </div>

            <!--Title & heart icon-->
            <div class="flex justify-between mt-3 gap-1">
                <h2 class="text-lg font-bold">Huishoudemmer inhoud 10 l</h2>
                <div class="bg-white rounded-full shadow-lg w-6 h-4 flex items-center justify-center"> <a href="#"><img src="public/img/heart.png" alt="Heart icon" class="w-2"></a>
                </div>
            </div>

            <!--Stars & reviews-->

            <div class="flex gap-2 my-1">

                <div class="flex items-center space-x-0.5">
                    <a href="#"><img src="public/img/yellowStar.png" alt="Yellow star icon" class="w-2"></a>
                    <a href="#"><img src="public/img/yellowStar.png" alt="Yellow star icon" class="w-2"></a>
                    <a href="#"><img src="public/img/yellowStar.png" alt="Yellow star icon" class="w-2"></a>
                    <a href="#"><img src="public/img/emptyStar.png" alt="Empty star icon" class="w-2"></a>
                    <a href="#"><img src="public/img/emptyStar.png" alt="Empty star icon" class="w-2"></a>
                </div>
                <div>
                    <p class="text-gray whitespace-nowrap">(12 reviews)</p>
                </div>
            </div>

            <!-- Description -->
            <div>
                <p class="text-gray">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eligendi cupiditate cum obcaecati voluptas nam nostrum consectetur?</p>
            </div>

            <!-- Stock & price-->
            <div class="flex justify-between mt-1 mb-2.5">
                <span class="text-light-blue border rounded-md border-solid border-light-blue p-0.5">Op voorraad</span>
                <span class="text-3xl font-semibold text-pink">2,42€</span>
            </div>

            <!-- Form POST -> choose amount + add to cart  -->
            <form action="#" method="post" class="flex justify-between items-center gap-1">
                <input type="hidden" name="productId" value="#">
                <input type="number" name="productAmount" value="1" min="1" class="border border-gray rounded-lg w-9 sm:w-8 lg:w-6 p-1">
                <button type="submit" class="bg-green text-white rounded font-medium p-1">Toevoegen aan winkelmand</button>
            </form>
        </div>
        <!--Einde Card 1-->

    </div>
</div>