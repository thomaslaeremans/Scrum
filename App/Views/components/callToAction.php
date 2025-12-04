<section class="w-full bg-gradient-to-r from-[#3399CC] to-[#7EC3E6] text-white py-8">

  <!-- Mobile & Tablet view -->
  <div class="container mx-auto mt-4 mb-4 px-2 sm:px-2 lg:px-0 md:px-0">
    <div class="max-w-7xl mx-auto px-0 block lg:hidden">
      <h2 class="text-2xl font-semibold mb-6">Service & contact</h2>

      <div class="flex flex-col items-start space-y-5 md:flex-row md:justify-start md:space-x-20 md:space-y-0">


        <div class="flex items-start space-x-1">
          <div class="text-2xl"><i class="fa-etch fa-solid fa-user" style="color: #ffffff;"></i></div>
          <div>
            <h3 class="font-semibold text-lg">Snel regelen in je account</h3>
            <p class="mt-1">
              <a href="<?php echo isset($user) ? '#' : 'loginController.php'; ?>"
                class="underline hover:opacity-80">
                Volg je bestelling</a>,
              <a href="<?php echo isset($user) ? '#' : 'loginController.php'; ?>" class="underline hover:opacity-80">beheer je gegevens</a>.
            </p>
          </div>
        </div>


        <div class="flex items-start space-x-1">
          <div class="text-2xl"><i class="fa-solid fa-phone" style="color: #ffffff;"></i></div>
          <div>
            <h3 class="font-semibold text-lg">Hulp nodig?</h3>
            <p class="mt-1 text-sm">
              Onze klanten­dienst is bereikbaar op <br>
              <a href="#" class="underline hover:opacity-80 text-sm">+32 123 456 78</a>
            </p>
          </div>
        </div>

      </div>
    </div>

    <!-- Desktop view -->
    <div class="hidden lg:flex w-full mx-0 px-0 justify-between items-stretch gap-4">

      <div class="flex-1 flex items-center text-left pl-1">
        <h2 class="text-3xl font-semibold">Service & contact</h2>
      </div>

      <div class="flex-1 flex items-center justify-end">

        <div class="flex items-start space-x-1">
          <div class="text-3xl"><i class="fa-etch fa-solid fa-user" style="color: #ffffff;"></i></div>
          <div>
            <h3 class="font-semibold text-lg">Snel regelen in je account</h3>
            <p class="mt-1 text-sm">
              <a href="<?php echo isset($user) ? '#' : 'loginController.php'; ?>"
                class="underline hover:opacity-80">
                Volg je bestelling</a>,
              <a href="<?php echo isset($user) ? '#' : 'loginController.php'; ?>" class="underline hover:opacity-80">beheer je gegevens</a>.
            </p>
          </div>
        </div>
      </div>


      <div class="flex-1 flex items-center justify-center">
        <div class="flex items-start space-x-1">
          <div class="text-3xl"><i class="fa-solid fa-phone" style="color: #ffffff;"></i></div>
          <div>
            <h3 class="font-semibold text-lg">Hulp nodig?</h3>
            <p class="mt-1 text-sm">
              Onze klanten­dienst is bereikbaar op <br>
              <a href="#" class="underline hover:opacity-80">+32 123 456 78</a>
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>