<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title ?>></title>
</head>
<body>
    <div>
        <h1>Winkelmandje</h1>
        <div>
            <h3>Product</h3>
            <h3>Aantal</h3>
            <h3>Prijs</h3>
        </div>
        <div>
            <div>
                <img>
                <p>Product x</p>
            </div>
            
            <div class="counter" aria-label="Aantal kiezen">
                <button id="decrease" aria-label="Verklein aantal">−</button>
                <input id="count" type="number" aria-label="Aantal" value="1" min="0" max="99" step="1" />
                <button id="increase" aria-label="Vergroot aantal">+</button>
            </div>

            <p></p>
            <p></p>
        </div>
    </div>
</body>

<script>
  (function () {
    const btnDec = document.getElementById('decrease');
    const btnInc = document.getElementById('increase');
    const input = document.getElementById('count');

    // Config
    const MIN = Number(input.min) || 0;
    const MAX = (input.max !== "") ? Number(input.max) : Infinity;
    const STEP = Number(input.step) || 1;

    function clamp(v) {
      return Math.min(MAX, Math.max(MIN, v));
    }

    function updateButtons() {
      const value = Number(input.value) || 0;
      btnDec.disabled = value <= MIN;
      btnInc.disabled = value >= MAX;
    }

    function changeBy(delta) {
      // lees current value, corrigeer indien ongeldig
      let current = Number(input.value);
      if (Number.isNaN(current)) current = MIN;
      let next = current + delta;
      next = clamp(next);
      input.value = next;
      input.dispatchEvent(new Event('change', { bubbles: true })); // handig voor forms/listeners
      updateButtons();
    }

    // Klik handlers
    btnDec.addEventListener('click', () => changeBy(-STEP));
    btnInc.addEventListener('click', () => changeBy(STEP));

    // Voorkom decimals als step 1
    input.addEventListener('input', () => {
      // houd het getal binnen min/max
      let v = input.value;
      // toestaan dat gebruiker tijdelijk lege waarde typt
      if (v === '' || v === '-' ) { updateButtons(); return; }
      let n = Number(v);
      if (Number.isNaN(n)) {
        // herstel naar min als onleesbaar
        input.value = MIN;
      } else {
        input.value = clamp(n);
      }
      updateButtons();
    });

    // Zorg ervoor dat bij blur lege/ongeldige waarden worden gecorrigeerd
    input.addEventListener('blur', () => {
      if (input.value === '' || Number.isNaN(Number(input.value))) {
        input.value = clamp(MIN);
        input.dispatchEvent(new Event('change', { bubbles: true }));
      }
      updateButtons();
    });

    // Toetsenbord ondersteuning: pijltjes omhoog/omlaag verhogen/verlagen
    input.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowUp') { e.preventDefault(); changeBy(STEP); }
      if (e.key === 'ArrowDown') { e.preventDefault(); changeBy(-STEP); }
      // PageUp/PageDown voor grotere stappen (optioneel)
      if (e.key === 'PageUp') { e.preventDefault(); changeBy(STEP * 10); }
      if (e.key === 'PageDown') { e.preventDefault(); changeBy(-STEP * 10); }
    });

    // initialisatie
    input.value = clamp(Number(input.value) || MIN);
    updateButtons();
  })();
</script>
</html>

