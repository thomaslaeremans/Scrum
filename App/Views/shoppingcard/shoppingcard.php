<head>
  <?php include_once 'App/Views/components/head.php'; ?>
  <title><?= $title; ?></title>
</head>

<body class="">
  <?php include_once "App/Views/components/navigatie.php"; ?>
  <div class="container mx-auto mt-4 mb-4 px-2 sm:px-2 lg:px-0 md:px-0">
    <div class="flex flex-col md:flex-row mt-2 p-2 md:mt-4 gap-3">
      <div class="bg-white md:w-[60%]">
        <div class="shopping-card-section p-2 rounded-xl shadow-[0_4px_10px_0_rgba(0,0,0,0.10)] flex flex-col gap-2">
          <h1 class="font-semibold text-h3">Winkelwagen</h1>
          <hr class="border-grey">

          <?php if (!empty($promoError) || !empty($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
              <?= htmlspecialchars($promoError ?? $error) ?>
            </div>
          <?php endif; ?>
          <?php if (!empty($_SESSION['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
              <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); // flash message verwijderen ?>
          <?php endif; ?>


          <?php if (!empty($promoSuccess)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
              <?= htmlspecialchars($promoSuccess) ?>
            </div>
          <?php endif; ?>

          <?php if (empty($cartItems)): ?>
            <div class="text-center py-8">
              <p class="text-xl text-gray-600 mb-4">Je winkelwagen is leeg</p>
              <a href="homeController.php" class="btn bg-peach text-white px-6 py-2 rounded-lg hover:bg-peach-dark">
                Naar producten
              </a>
            </div>
          <?php else: ?>

            <div class="products flex flex-col flex-wrap gap-1 gap-y-2">
              <?php foreach ($cartItems as $item): ?>
                <!-- data voor de juiste afbeelding -->
                <?php $productId = $item['id'];
                $categoryId = $categoryService->getCategoryByProductId($productId);
                $categoryName = $categoryService->getCategoryNameById($categoryId);
                include_once('App/Helper/CategoryImages.php');
                $imageUrl = $categoryLinks[strtolower($categoryName)] ?? "https://picsum.photos/1200/675";
                ?>
                <div
                  class="product-shopping-card border-2 border-grey p-2 rounded-xl flex justify-between items-center flex-wrap gap-y-2 sm:w-full sm:flex-row">
                  <div class="product-heading flex  gap-1 w-full flex-wrap">
                    <img class="w-13 h-15 object-cover" src="<?= htmlspecialchars($imageUrl) ?>" alt="product afbeelding"
                      srcset="" class="w-full max-h-full object-cover ob sm:w-auto">
                    <div class="product-info w-full flex flex-col justify-between sm:flex-1">
                      <h3 class="text-h6 font-semibold break-words"><?= htmlspecialchars($item['name']) ?></h3>
                      <div class="product-data flex justify-between mt-1">
                        <p class="font-extralight text-dark-grey text-sm">Artikelnr:
                          <span><?= htmlspecialchars($item['ean']) ?></span>
                        </p>
                        <p class="font-extralight text-dark-grey text-sm">Voorraad: <span
                            class="stockAmount"><?= htmlspecialchars($item['stock']) ?></span>
                        </p>
                      </div><!-- /.product-data -->
                      <p class="text-xl w-full text-right">
                        <?= number_format($item['productTot'], '2', ',', '.') ?>€
                      </p>
                      <div class="hidden sm:inline-block mt-2">
                        <div class="test flex justify-between w-full">
                          <div class="amount-section inline-block">
                            <div class="flex items-center gap-2">
                              <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1">
                                <!-- FORM BUTTON MIN-->
                                <form action="cartController.php" method="post">
                                  <input type="hidden" name="action" value="update">
                                  <input type="hidden" name="productId" value="<?= $item['id']; ?>">
                                  <input type="hidden" name="productAmount" value="<?= max(0, $item['amount'] - 1) ?>">
                                  <button type="submit" class="minusBtn font-light">−</button> <!--BUTTON MIN-->
                                </form>
                                <div class="w-px h-2 bg-gray-300"></div>
                                <input class="amountValue text-md font-semibold w-4 text-center" type="number"
                                  value="<?= htmlspecialchars($item['amount']) ?>" min="0"
                                  max="<?= htmlspecialchars($item['stock']) ?>">
                                <div class="w-px h-2 bg-gray-300"></div>
                                <!-- FORM BUTTON PLUS-->
                                <form action="cartController.php" method="post">
                                  <input type="hidden" name="action" value="update">
                                  <input type="hidden" name="productId" value="<?= $item['id']; ?>">
                                  <input type="hidden" name="productAmount" value="<?= max(0, $item['amount'] + 1) ?>">
                                  <button type="submit" class="plusBtn font-light">+</button><!--BUTTON PLUS-->
                                </form>
                              </div>

                              <form action="cartController.php" method="post">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="productId" value="<?= $item['id']; ?>">
                                <button type="submit" class="text-red-600 hover:text-red-800"
                                  onsubmit="return confirm('Weet je zeker dat je dit product wilt verwijderen?');">
                                  <span class="icon-bin2"></span>
                                </button>
                              </form>
                            </div><!-- /.flex items-center -->
                          </div><!-- /.amount -->

                        </div><!-- /.test -->
                      </div><!-- /.hidden sm:inline-block -->

                    </div><!-- /.product-info -->
                  </div><!-- /.product-heading -->

                  <div class="amount-section sm:hidden">
                    <div class="flex items-center gap-2">
                      <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1">
                        <!-- FORM BUTTON MIN-->
                        <form action="cartController.php" method="post">
                          <input type="hidden" name="action" value="update">
                          <input type="hidden" name="productId" value="<?= $item['id']; ?>">
                          <input type="hidden" name="productAmount" value="<?= max(0, $item['amount'] - 1) ?>">
                          <button type="submit" class="minusBtn font-light">−</button> <!--BUTTON MIN-->
                        </form>
                        <div class="w-px h-2 bg-gray-300"></div>
                        <input class="amountValue text-md font-semibold w-4 text-center" type="number"
                          value="<?= htmlspecialchars($item['amount']) ?>" min="0"
                          max="<?= htmlspecialchars($item['stock']) ?>">
                        <div class="w-px h-2 bg-gray-300"></div>
                        <!-- FORM BUTTON PLUS-->
                        <form action="cartController.php" method="post">
                          <input type="hidden" name="action" value="update">
                          <input type="hidden" name="productId" value="<?= $item['id']; ?>">
                          <input type="hidden" name="productAmount" value="<?= max(0, $item['amount'] + 1) ?>">
                          <button type="submit" class="plusBtn font-light">+</button>
                        </form>
                      </div>

                      <form action="cartController.php" method="post">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="productId" value="<?= $item['id']; ?>">
                        <button type="submit" class="text-red-600 hover:text-red-800"
                          onsubmit="return confirm('Weet je zeker dat je dit product wilt verwijderen?');">
                          <span class="icon-bin2"></span>
                        </button>
                      </form>
                    </div><!-- /.flex items-center -->
                  </div><!-- /.amount -->
                </div><!-- /.product-shopping-card -->

              <?php endforeach; ?>

            </div><!-- /.products -->

            <div class="checkout flex w-full justify-between items-center  sm:px-2">
              <a class="font-semibold hover:text-peach" href="homeController.php">Terug</a>
              <form action="cartController.php" method="post">
                <input type="hidden" name="action" value="clear_cart">
                <button type="submit"
                  class="btn text-center p-1.5 py-1 bg-white rounded-lg text-peach border-2 border-peach duration-155 cursor-pointer hover:bg-peach hover:text-white"
                  onsubmit="return confirm('Weet je zeker dat je je winkelwagen wilt legen?');">
                  Winkelmand leegmaken
                </button>
              </form>
            </div><!-- /.checkout -->

          <?php endif; ?>
        </div><!-- /.shopping-card-section -->
      </div><!-- /.bg-white -->

      <div class="bg-white md:p-0 md:w-[40%]">
        <div class="shopping-card-section p-2 rounded-xl shadow-[0_4px_10px_0_rgba(0,0,0,0.10)] flex flex-col gap-2">
          <h1 class="font-semibold text-h3">Samenvatting</h1>
          <hr class="border-grey">

          <div class="subtotal font-extralight text-dark-grey flex justify-between">
            <span>Subtotaal</span>
            <span><?= number_format($summary['subTot'], 2, ',', '.') ?>€</span>
          </div><!-- /.subtotal -->

          <div class="discount font-extralight text-dark-grey flex justify-between">
            <span>
              Korting
              <?php if (!empty($summary['promoCode'])): ?>
                (<?= htmlspecialchars($summary['promoCode']) ?>)
              <?php endif; ?>
            </span>
            <span>
              <?php if (!empty($summary['discount']) && $summary['discount'] > 0): ?>
                -<?= number_format($summary['discount'], 2, ',', '.') ?>€
              <?php else: ?>
                0,00€
              <?php endif; ?>
            </span>
          </div><!-- /.discount -->

          <div class="vatFee font-extralight text-dark-grey flex justify-between">
            <span>BTW</span>
            <span>21%</span>
          </div><!-- /.tax -->

          <div class="total flex justify-between">
            <span class="font-semibold">Totaal</span>
            <span class="font-semibold text-xl">
              <?= number_format($summary['total'] ?? 0, 2, ',', '.') ?>€
            </span>
          </div><!-- /.total -->

          <hr class="border-grey">

          <div class="discount-section">
            <h3 class="text-h6">Kortingscode</h3><!-- /.text-h6 -->

            <!-- Promo toepassen -->
            <form action="cartController.php" method="post" class="flex justify-center items-center flex-col w-full">
              <input type="hidden" name="action" value="apply_promo">
              <div class="form-group w-full">
                <input type="text" name="promoCode" class="form-control px-1.5 py-1.5 bg-light-grey rounded-lg w-full"
                  placeholder="Kortingscode">
                <div class="form-group text-right mt-2 w-full">
                  <button type="submit"
                    class="btn btn-success w-full text-center p-1.5 bg-white rounded-lg text-blue border-2 border-blue duration-155 cursor-pointer hover:bg-blue hover:text-white">
                    Valideer je korting
                  </button>
                </div><!-- form-group -->
              </div><!-- form-group -->
            </form>

            <!-- Promo verwijderen (alleen tonen als er één actief is) -->
            <?php if (!empty($summary['promoCode'])): ?>
              <form action="cartController.php" method="post" class="form-group w-full mt-2">
                <input type="hidden" name="action" value="remove_promo">
                <button type="submit" class="text-sm text-red-600 underline hover:text-red-800 text-left">
                  Verwijder huidige kortingscode
                </button>
              </form>
            <?php endif; ?>

            <form action="BestellingController.php" method="post" class="w-full mt-4">
              <div class="form-group w-full">
                <label class="flex gap-2 cursor-pointer">
                  <input type="checkbox" name="terms" class="" required>
                  <span class="text-sm leading-tight">
                    Ik ga akkoord met de
                    <a href="extraInfoController.php?page=privacy" class="text-blue hover:underline">privacy policy</a>
                    en de
                    <a href="extraInfoController.php?page=terms"
                      class="text-blue hover:underline">gebruikersvoorwaarden</a>.
                  </span>
                </label>

                <button type="button" id="checkoutBtn"
                  class="btn btn-success mt-2 w-full text-center p-1 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">
                  Verder naar bestellen
                </button>
                <!-- Modal voor betaalmethode -->
                <div id="paymentModal"
                  class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
                  <div class="bg-white rounded-xl p-6 w-11/12 max-w-md shadow-lg">
                    <h2 class="text-h5 font-semibold mb-4">Kies betaalmethode</h2>
                    <form action="BestellingController.php" method="post" id="paymentForm">

                      <div class="flex flex-col gap-4">
                        <!-- Kaart -->
                        <button type="submit" name="betaalwijze" value="2"
                          class="btn bg-green text-white rounded-lg py-2 hover:bg-green-dark">
                          Kaart
                        </button>

                        <!-- Overschrijving -->
                        <button type="submit" name="betaalwijze" value="1"
                          class="btn bg-green text-white rounded-lg py-2 hover:bg-green-dark">
                          Overschrijving
                        </button>

                        <!-- Annuleer -->
                        <button type="button" id="closeModal"
                          class="btn bg-gray-300 text-black rounded-lg py-2 hover:bg-gray-400 mt-2">
                          Annuleer
                        </button>
                      </div>
                    </form>
                  </div>
                </div>


                <script>
                  const modal = document.getElementById('paymentModal');
                  const checkoutBtn = document.getElementById('checkoutBtn');
                  const closeModal = document.getElementById('closeModal');

                  checkoutBtn.addEventListener('click', () => {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                  });

                  closeModal.addEventListener('click', () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                  });

                  modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                      modal.classList.add('hidden');
                      modal.classList.remove('flex');
                    }
                  });
                </script>