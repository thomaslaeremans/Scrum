<!DOCTYPE html>
<html lang="en">

<head>
  <?php include_once 'App/Views/components/head.php'; ?>
  <title><?= $title; ?></title>
</head>
<?php include_once 'App/Views/components/navigatie.php'; ?>

<body class="">
  <div class="flex flex-col md:flex-row md:gap-2 md:p-2">
    <div class="bg-white p-2 sm:p-0 md:w-[60%]">
      <div class="shopping-card-section p-2 rounded-xl shadow-[0_4px_10px_0_rgba(0,0,0,0.10)] flex flex-col gap-2">
        <h1 class="font-semibold text-h3">Winkelwagen</h1>
        <hr class="border-grey">
        <div class="products flex flex-col flex-wrap gap-1 gap-y-2">
          <div
            class="product-shopping-card border-2 border-grey p-2 rounded-xl flex justify-between items-center flex-wrap gap-y-2 sm:w-full sm:flex-row">
            <div class="product-heading flex  gap-1 w-full flex-wrap">
              <img src="https://dummyimage.com/120x120" alt="" srcset=""
                class="w-full max-h-full object-cover ob sm:w-auto">
              <div class="product-info w-full flex flex-col justify-between sm:flex-1">
                <h3 class="text-h6 font-semibold break-words">Huishoudemmer inhoud 10 l</h3>
                <div class="product-data flex justify-between mt-1">
                  <p class="font-extralight text-dark-grey text-sm">Artikelnr: <span>5499999000019</span></p>
                  <p class="font-extralight text-dark-grey text-sm">Voorraad: <span class="stockAmount">12</span>
                  </p>
                </div><!-- /.product-data -->
                <div class="hidden sm:inline-block mt-2">
                  <div class="test flex justify-between w-full">
                    <div class="amount-section inline-block">
                      <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1.5">
                        <button class="minusBtn font-light">−</button>
                        <div class="w-px h-2 bg-gray-300"></div>
                        <input class="amountValue text-md font-semibold w-5" type="number" value="1" min="0">
                        <div class="w-px h-2 bg-gray-300"></div>
                        <button class="plusBtn font-light">+</button>
                      </div>
                    </div><!-- /.amount -->
                    <p class="text-xl inline-block">29,95€</p>
                  </div><!-- /.test -->
                </div><!-- /.hidden sm:inline-block -->

              </div><!-- /.product-info -->
            </div><!-- /.product-heading -->

            <div class="amount-section sm:hidden">
              <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1.5">
                <button class="minusBtn font-light">−</button>
                <div class="w-px h-2 bg-gray-300"></div>
                <input class="amountValue text-md font-semibold w-5" type="number" value="1" min="0">
                <div class="w-px h-2 bg-gray-300"></div>
                <button class="plusBtn font-light">+</button>
              </div>
            </div><!-- /.amount -->
            <p class="text-xl sm:hidden">29,95€</p>

            <button
              class="w-full h-4 bg-red-700 rounded-lg text-white font-semibold border-2 border-red-700 hover:text-red-700 hover:bg-white">Verwijder</button>
          </div><!-- /.product-shopping-card -->

          <div
            class="product-shopping-card border-2 border-grey p-2 rounded-xl flex justify-between items-center flex-wrap gap-y-2 sm:w-full sm:flex-row">
            <div class="product-heading flex  gap-1 w-full flex-wrap">
              <img src="https://dummyimage.com/120x120" alt="" srcset=""
                class="w-full max-h-full object-cover ob sm:w-auto">
              <div class="product-info w-full flex flex-col justify-between sm:flex-1">
                <h3 class="text-h6 font-semibold break-words">Huishoudemmer inhoud 10 l</h3>
                <div class="product-data flex justify-between mt-1">
                  <p class="font-extralight text-dark-grey text-sm">Artikelnr: <span>5499999000019</span></p>
                  <p class="font-extralight text-dark-grey text-sm">Voorraad: <span class="stockAmount">12</span>
                  </p>
                </div><!-- /.product-data -->
                <div class="hidden sm:inline-block mt-2">
                  <div class="test flex justify-between w-full">
                    <div class="amount-section inline-block">
                      <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1.5">
                        <button class="minusBtn font-light">−</button>
                        <div class="w-px h-2 bg-gray-300"></div>
                        <input class="amountValue text-md font-semibold w-5 text-center" type="number" value="1"
                          min="0">
                        <div class="w-px h-2 bg-gray-300"></div>
                        <button class="plusBtn font-light">+</button>
                      </div>
                    </div><!-- /.amount -->
                    <p class="text-xl inline-block">29,95€</p>
                  </div><!-- /.test -->
                </div><!-- /.hidden sm:inline-block -->

              </div><!-- /.product-info -->
            </div><!-- /.product-heading -->

            <div class="amount-section sm:hidden">
              <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1.5">
                <button class="minusBtn font-light">−</button>
                <div class="w-px h-2 bg-gray-300"></div>
                <input class="amountValue text-md font-semibold w-5" type="number" value="1" min="0">
                <div class="w-px h-2 bg-gray-300"></div>
                <button class="plusBtn font-light">+</button>
              </div>
            </div><!-- /.amount -->
            <p class="text-xl sm:hidden">29,95€</p>

            <button
              class="w-full h-4 bg-red-700 rounded-lg text-white font-semibold border-2 border-red-700 hover:text-red-700 hover:bg-white">Verwijder</button>
          </div><!-- /.product-shopping-card -->


          <div
            class="product-shopping-card border-2 border-grey p-2 rounded-xl flex justify-between items-center flex-wrap gap-y-2 sm:w-full sm:flex-row">
            <div class="product-heading flex  gap-1 w-full flex-wrap">
              <img src="https://dummyimage.com/120x120" alt="" srcset=""
                class="w-full max-h-full object-cover ob sm:w-auto">
              <div class="product-info w-full flex flex-col justify-between sm:flex-1">
                <h3 class="text-h6 font-semibold break-words">Huishoudemmer inhoud 10 l</h3>
                <div class="product-data flex justify-between mt-1">
                  <p class="font-extralight text-dark-grey text-sm">Artikelnr: <span>5499999000019</span></p>
                  <p class="font-extralight text-dark-grey text-sm">Voorraad: <span class="stockAmount">12</span>
                  </p>
                </div><!-- /.product-data -->
                <div class="hidden sm:inline-block mt-2">
                  <div class="test flex justify-between w-full">
                    <div class="amount-section inline-block">
                      <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1.5">
                        <button class="minusBtn font-light">−</button>
                        <div class="w-px h-2 bg-gray-300"></div>
                        <input class="amountValue text-md font-semibold w-5" type="number" value="1" min="0">
                        <div class="w-px h-2 bg-gray-300"></div>
                        <button class="plusBtn font-light">+</button>
                      </div>
                    </div><!-- /.amount -->
                    <p class="text-xl inline-block">29,95€</p>
                  </div><!-- /.test -->
                </div><!-- /.hidden sm:inline-block -->

              </div><!-- /.product-info -->
            </div><!-- /.product-heading -->

            <div class="amount-section sm:hidden">
              <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1.5">
                <button class="minusBtn font-light">−</button>
                <div class="w-px h-2 bg-gray-300"></div>
                <input class="amountValue text-md font-semibold w-5" type="number" value="1" min="0">
                <div class="w-px h-2 bg-gray-300"></div>
                <button class="plusBtn font-light">+</button>
              </div>
            </div><!-- /.amount -->
            <p class="text-xl sm:hidden">29,95€</p>

            <button
              class="w-full h-4 bg-red-700 rounded-lg text-white font-semibold border-2 border-red-700 hover:text-red-700 hover:bg-white">Verwijder</button>
          </div><!-- /.product-shopping-card -->


          <div
            class="product-shopping-card border-2 border-grey p-2 rounded-xl flex justify-between items-center flex-wrap gap-y-2 sm:w-full sm:flex-row">
            <div class="product-heading flex  gap-1 w-full flex-wrap">
              <img src="https://dummyimage.com/120x120" alt="" srcset=""
                class="w-full max-h-full object-cover ob sm:w-auto">
              <div class="product-info w-full flex flex-col justify-between sm:flex-1">
                <h3 class="text-h6 font-semibold break-words">Huishoudemmer inhoud 10 l</h3>
                <div class="product-data flex justify-between mt-1">
                  <p class="font-extralight text-dark-grey text-sm">Artikelnr: <span>5499999000019</span></p>
                  <p class="font-extralight text-dark-grey text-sm">Voorraad: <span class="stockAmount">12</span>
                  </p>
                </div><!-- /.product-data -->
                <div class="hidden sm:inline-block mt-2">
                  <div class="test flex justify-between w-full">
                    <div class="amount-section inline-block">
                      <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1.5">
                        <button class="minusBtn font-light">−</button>
                        <div class="w-px h-2 bg-gray-300"></div>
                        <input class="amountValue text-md font-semibold w-5" type="number" value="1" min="0">
                        <div class="w-px h-2 bg-gray-300"></div>
                        <button class="plusBtn font-light">+</button>
                      </div>
                    </div><!-- /.amount -->
                    <p class="text-xl inline-block">29,95€</p>
                  </div><!-- /.test -->
                </div><!-- /.hidden sm:inline-block -->

              </div><!-- /.product-info -->
            </div><!-- /.product-heading -->

            <div class="amount-section sm:hidden">
              <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1.5">
                <button class="minusBtn font-light">−</button>
                <div class="w-px h-2 bg-gray-300"></div>
                <input class="amountValue text-md font-semibold w-5" type="number" value="1" min="0">
                <div class="w-px h-2 bg-gray-300"></div>
                <button class="plusBtn font-light">+</button>
              </div>
            </div><!-- /.amount -->
            <p class="text-xl sm:hidden">29,95€</p>

            <button
              class="w-full h-4 bg-red-700 rounded-lg text-white font-semibold border-2 border-red-700 hover:text-red-700 hover:bg-white">Verwijder</button>
          </div><!-- /.product-shopping-card -->


          <div
            class="product-shopping-card border-2 border-grey p-2 rounded-xl flex justify-between items-center flex-wrap gap-y-2 sm:w-full sm:flex-row">
            <div class="product-heading flex  gap-1 w-full flex-wrap">
              <img src="https://dummyimage.com/120x120" alt="" srcset=""
                class="w-full max-h-full object-cover ob sm:w-auto">
              <div class="product-info w-full flex flex-col justify-between sm:flex-1">
                <h3 class="text-h6 font-semibold break-words">Huishoudemmer inhoud 10 l</h3>
                <div class="product-data flex justify-between mt-1">
                  <p class="font-extralight text-dark-grey text-sm">Artikelnr: <span>5499999000019</span></p>
                  <p class="font-extralight text-dark-grey text-sm">Voorraad: <span class="stockAmount">12</span>
                  </p>
                </div><!-- /.product-data -->
                <div class="hidden sm:inline-block mt-2">
                  <div class="test flex justify-between w-full">
                    <div class="amount-section inline-block">
                      <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1.5">
                        <button class="minusBtn font-light">−</button>
                        <div class="w-px h-2 bg-gray-300"></div>
                        <input class="amountValue text-md font-semibold w-5" type="number" value="1" min="0">
                        <div class="w-px h-2 bg-gray-300"></div>
                        <button class="plusBtn font-light">+</button>
                      </div>
                    </div><!-- /.amount -->
                    <p class="text-xl inline-block">29,95€</p>
                  </div><!-- /.test -->
                </div><!-- /.hidden sm:inline-block -->

              </div><!-- /.product-info -->
            </div><!-- /.product-heading -->

            <div class="amount-section sm:hidden">
              <div class="flex items-center bg-gray-100 rounded-lg px-1.5 py-0.5 gap-1.5">
                <button class="minusBtn font-light">−</button>
                <div class="w-px h-2 bg-gray-300"></div>
                <input class="amountValue text-md font-semibold w-5" type="number" value="1" min="0">
                <div class="w-px h-2 bg-gray-300"></div>
                <button class="plusBtn font-light">+</button>
              </div>
            </div><!-- /.amount -->
            <p class="text-xl sm:hidden">29,95€</p>

            <button
              class="w-full h-4 bg-red-700 rounded-lg text-white font-semibold border-2 border-red-700 hover:text-red-700 hover:bg-white">Verwijder</button>
          </div><!-- /.product-shopping-card -->


        </div><!-- /.products -->

        <div class="checkout flex w-full justify-between items-center  sm:px-2">
          <a class="font-semibold hover:text-peach" href="#">Terug</a>
          <button type="submit"
            class="btn text-center p-1.5 py-1 bg-white rounded-lg text-peach border-2 border-peach duration-155 cursor-pointer hover:bg-peach hover:text-white">
            Annuleer bestelling
          </button>
        </div><!-- /.checkout -->
      </div><!-- /.shopping-card-section -->
    </div><!-- /.bg-white -->

    <div class="bg-white p-2 md:p-0 md:w-[40%]">
      <div class="shopping-card-section p-2 rounded-xl shadow-[0_4px_10px_0_rgba(0,0,0,0.10)] flex flex-col gap-2">
        <h1 class="font-semibold text-h3">Samenvatting</h1>
        <hr class="border-grey">
        <div class="subtotal font-extralight text-dark-grey flex justify-between">
          <span>Subtotaal</span>
          <span>29,95€</span>
        </div><!-- /.subtotal -->

        <div class="discount font-extralight text-dark-grey flex justify-between">
          <span>Korting</span>
          <div class="box flex gap-1">
            <span>-</span><span>29,95€</span>
          </div><!-- /.box -->
        </div><!-- /.discount -->
        <div class="shipmentfee font-extralight text-dark-grey flex justify-between">
          <span>Leveringskosten</span>
          <span>29,95€</span>
        </div><!-- /.discount -->
        <div class="shipmentfee font-extralight text-dark-grey flex justify-between">
          <span>BTW</span>
          <span>29,95€</span>
        </div><!-- /.tax -->
        <div class="total flex justify-between">
          <span class="font-semibold">Totaal</span>
          <span class="font-semibold text-xl">29,95€</span>
        </div><!-- /.total -->
        <hr class="border-grey">
        <div class="discount-section">
          <h3 class="text-h8">Kortingscode</h3><!-- /.text-h6 -->
          <form action="" method="post" class="flex justify-center items-center flex-col w-full mt-1">
            <div class="form-group w-full">
              <input type="text" name="couponcode" class="form-control px-1.5 py-1.5 bg-light-grey rounded-lg w-full"
                placeholder="Vul hier je code in ...">
              <div class="form-group text-right mt-2 w-full">
                <button type="submit"
                  class="btn btn-success w-full text-center p-1 bg-white rounded-lg text-blue border-2 border-blue duration-155 cursor-pointer hover:bg-blue hover:text-white">
                  Valideer je korting
                </button>
              </div><!-- form-group -->
            </div><!-- form-group -->

            <div class="form-group w-full mt-2">
              <hr class="border-grey mb-2">
              <label class="flex  gap-2 cursor-pointer">
                <input type="checkbox" name="terms" class="" required>
                <span class="text-sm leading-tight">
                  Ik ga akkoord met de
                  <a href="/privacy-policy" class="text-blue hover:underline">privacy policy</a>
                  en de
                  <a href="#" class="text-blue hover:underline">gebruikersvoorwaarden</a>.
                </span>
              </label>

              <button type="submit"
                class="btn btn-success mt-2 w-full text-center p-1 bg-green rounded-lg text-white border-2 border-green duration-155 cursor-pointer hover:bg-white hover:text-green">
                Verder naar bestellen
              </button>
            </div><!-- /.form-group -->
          </form>
        </div><!-- /.discount-section -->
      </div>
    </div><!-- /.bg-white -->
  </div><!-- /.flex flex-col sm:flex-row -->
</body>

<script>
  const cards = document.querySelectorAll('.product-shopping-card');

  function stockCheck(amount, stock) {
    if (amount > stock) {
      alert('Voorraad is beperkt.');
      return stock;
    }

    if (amount < 0) {
      alert('Je kan niet onder 0');
      return 0;
    }

    return amount;
  }

  cards.forEach(card => {
    const minusBtn = card.querySelector('.minusBtn');
    const plusBtn = card.querySelector('.plusBtn');
    const stockValue = card.querySelector('.stockAmount');
    const amountValue = card.querySelector('.amountValue');

    plusBtn.addEventListener('click', () => {
      let amount = Number(amountValue.value);
      const stock = Number(stockValue.innerText);

      amount++;
      amount = stockCheck(amount, stock);

      amountValue.value = amount;
    });

    minusBtn.addEventListener('click', () => {
      let amount = Number(amountValue.value);
      const stock = Number(stockValue.innerText);

      amount--;
      amount = stockCheck(amount, stock);

      amountValue.value = amount;
    });

    amountValue.addEventListener('blur', () => {
      let amount = Number(amountValue.value);
      const stock = Number(stockValue.innerText);

      amount = stockCheck(amount, stock);

      amountValue.value = amount;
    });
  });
</script>

</html>