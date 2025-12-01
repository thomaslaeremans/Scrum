<?php
session_start();
require __DIR__ . '/vendor/autoload.php';

use App\Services\CartService;
use App\Services\ProductService;

$cartService = new CartService();
$productService = new ProductService();
$cartDetails = $cartService->getCartDetails();

// Get any flash messages
$promoError = $_SESSION['promo_error'] ?? null;
$promoSuccess = $_SESSION['promo_success'] ?? null;
unset($_SESSION['promo_error'], $_SESSION['promo_success']);

// Get some products for testing (assuming you have products in DB)
// You may need to adjust this based on your actual product structure
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Winkelmand & Promo Code Test</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h1, h2 { margin-bottom: 20px; color: #333; }

        .container { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }

        /* Products Section */
        .products-section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .product-item {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #fafafa;
        }
        .product-item strong { display: block; margin-bottom: 8px; color: #2c3e50; }
        .product-form { display: flex; gap: 10px; align-items: center; }
        .product-form input[type="number"] {
            width: 60px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        .btn-primary { background: #3498db; color: white; }
        .btn-primary:hover { background: #2980b9; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-danger:hover { background: #c0392b; }
        .btn-success { background: #27ae60; color: white; }
        .btn-success:hover { background: #229954; }

        /* Cart Section */
        .cart-section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .cart-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-item:last-child { border-bottom: none; }
        .cart-item-info { flex: 1; }
        .cart-item-info strong { display: block; margin-bottom: 5px; }
        .cart-item-info span { color: #666; font-size: 14px; }
        .cart-item-actions form { display: inline; }

        /* Promo Section */
        .promo-section {
            background: #e8f5e9;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            border: 2px solid #4caf50;
        }
        .promo-form {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .promo-form input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .applied-promo {
            background: #d4edda;
            padding: 15px;
            margin-top: 15px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #c3e6cb;
        }

        /* Messages */
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            margin: 15px 0;
            border-radius: 4px;
            border: 1px solid #f5c6cb;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            margin: 15px 0;
            border-radius: 4px;
            border: 1px solid #c3e6cb;
        }

        /* Totals */
        .totals {
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 16px;
        }
        .totals-row.discount { color: #27ae60; font-weight: bold; }
        .totals-row.total {
            font-weight: bold;
            font-size: 20px;
            border-top: 2px solid #333;
            padding-top: 15px;
            margin-top: 10px;
            color: #2c3e50;
        }

        .empty-cart {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .test-products {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #ffeaa7;
        }
        .test-products h3 { margin-bottom: 10px; color: #856404; }
        .test-products ul { margin-left: 20px; color: #856404; }
    </style>
</head>
<body>
    <h1>🛒 Winkelmand & Promo Code Test</h1>

    <?php if ($promoError): ?>
        <div class="error">❌ <?= htmlspecialchars($promoError) ?></div>
    <?php endif; ?>

    <?php if ($promoSuccess): ?>
        <div class="success">✅ <?= htmlspecialchars($promoSuccess) ?></div>
    <?php endif; ?>

    <div class="test-products">
        <h3>📋 Test Instructies:</h3>
        <ul>
            <li>Voeg producten toe aan je winkelmand met het aantal</li>
            <li>Test promo codes (bijv: SUMMER10, WINTER25, etc.)</li>
            <li>Bekijk hoe de korting wordt berekend (10% van subtotaal)</li>
            <li>Eenmalige codes worden verwijderd na gebruik (bij order completion)</li>
        </ul>
    </div>

    <div class="container">
        <!-- Left: Add Products -->
        <div class="products-section">
            <h2>Producten Toevoegen</h2>

            <!-- Quick Add Test Products -->
            <div class="product-item">
                <strong>Test Product 1 - €10.00</strong>
                <form method="POST" action="cartController.php" class="product-form">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="productId" value="1">
                    <input type="number" name="productAmount" value="1" min="1" max="99">
                    <button type="submit" class="btn btn-primary">Toevoegen</button>
                </form>
            </div>

            <div class="product-item">
                <strong>Test Product 2 - €25.50</strong>
                <form method="POST" action="cartController.php" class="product-form">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="productId" value="2">
                    <input type="number" name="productAmount" value="1" min="1" max="99">
                    <button type="submit" class="btn btn-primary">Toevoegen</button>
                </form>
            </div>

            <div class="product-item">
                <strong>Test Product 3 - €50.00</strong>
                <form method="POST" action="cartController.php" class="product-form">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="productId" value="3">
                    <input type="number" name="productAmount" value="1" min="1" max="99">
                    <button type="submit" class="btn btn-primary">Toevoegen</button>
                </form>
            </div>

            <div class="product-item">
                <strong>Custom Product ID</strong>
                <form method="POST" action="cartController.php" class="product-form">
                    <input type="hidden" name="action" value="add">
                    <input type="number" name="productId" placeholder="Product ID" min="1" style="width: 100px;">
                    <input type="number" name="productAmount" value="1" min="1" max="99">
                    <button type="submit" class="btn btn-primary">Toevoegen</button>
                </form>
            </div>
        </div>

        <!-- Right: Cart -->
        <div class="cart-section">
            <h2>Jouw Winkelmand</h2>

            <?php if (!empty($cartDetails['items'])): ?>
                <?php foreach ($cartDetails['items'] as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <strong><?= htmlspecialchars($item['name']) ?></strong>
                            <span>
                                <?= $item['amount'] ?>x €<?= number_format($item['price'], 2, ',', '.') ?>
                                = €<?= number_format($item['subTot'], 2, ',', '.') ?>
                            </span>
                        </div>
                        <div class="cart-item-actions">
                            <form method="POST" action="cartController.php">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="productId" value="<?= $item['id'] ?>">
                                <button type="submit" class="btn btn-danger">Verwijderen</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Promo Code Section -->
                <div class="promo-section">
                    <h3>🎟️ Promotiecode</h3>

                    <?php if ($cartDetails['promoCode']): ?>
                        <div class="applied-promo">
                            <span>
                                <strong>Toegepast:</strong> <?= htmlspecialchars($cartDetails['promoCode']) ?>
                                (10% korting)
                            </span>
                            <form method="POST" action="cartController.php" style="margin: 0;">
                                <input type="hidden" name="action" value="remove_promo">
                                <button type="submit" class="btn btn-danger">Verwijderen</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <form method="POST" action="cartController.php" class="promo-form">
                            <input type="hidden" name="action" value="apply_promo">
                            <input type="text" name="promoCode" placeholder="bijv: SUMMER10" required>
                            <button type="submit" class="btn btn-success">Toepassen</button>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- Totals -->
                <div class="totals">
                    <div class="totals-row">
                        <span>Subtotaal:</span>
                        <span>€<?= number_format($cartDetails['subtotal'], 2, ',', '.') ?></span>
                    </div>

                    <?php if ($cartDetails['discount'] > 0): ?>
                        <div class="totals-row discount">
                            <span>Korting (<?= htmlspecialchars($cartDetails['promoCode']) ?>):</span>
                            <span>-€<?= number_format($cartDetails['discount'], 2, ',', '.') ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="totals-row total">
                        <span>Totaal:</span>
                        <span>€<?= number_format($cartDetails['total'], 2, ',', '.') ?></span>
                    </div>
                </div>

                <button class="btn btn-success" style="width: 100%; padding: 12px; font-size: 16px;">
                    Afrekenen (€<?= number_format($cartDetails['total'], 2, ',', '.') ?>)
                </button>

            <?php else: ?>
                <div class="empty-cart">
                    <p>Je winkelmand is leeg</p>
                    <p style="font-size: 14px; margin-top: 10px;">Voeg producten toe om te beginnen</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Debug Section -->
    <div style="margin-top: 30px; padding: 20px; background: white; border-radius: 8px;">
        <h3>🔍 Debug Info</h3>
        <details>
            <summary style="cursor: pointer; padding: 10px; background: #f8f9fa; border-radius: 4px;">
                Klik om session data te bekijken
            </summary>
            <pre style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin-top: 10px; overflow-x: auto;"><?php print_r($_SESSION); ?></pre>
        </details>

        <details style="margin-top: 10px;">
            <summary style="cursor: pointer; padding: 10px; background: #f8f9fa; border-radius: 4px;">
                Klik om cart details te bekijken
            </summary>
            <pre style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin-top: 10px; overflow-x: auto;"><?php print_r($cartDetails); ?></pre>
        </details>
    </div>

</body>
</html>
