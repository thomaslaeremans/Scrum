<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\OrderDAO;
use App\Entities\Order;
use App\Entities\OrderLine;
use App\Entities\Product;
use DateTime;

class OrderHistoryService
{
    private OrderDAO $orderDAO;

    public function __construct(OrderDAO $orderDAO)
    {
        $this->orderDAO = $orderDAO;
    }

    public function getOrderHistoryForUser(int $klantId): array
    {
        $orders = [];

        // Fetch orders
        $orderRows = $this->orderDAO->getOrdersByClientId($klantId);

        foreach ($orderRows as $row) {

            // Fix NULL annulatiedatum
            $annulatieDatum = $row['annulatiedatum'] ? new DateTime($row['annulatiedatum']) : null;


            // Create Order entity
            $order = new Order(
                (int)$row['bestelId'],
                new DateTime($row['besteldatum']),
                (int)$row['klantId'],
                (int)$row['betaald'],
                $row['betalingscode'] ?? null,
                (int)$row['betaalwijzeId'],
                (int)$row['annulatie'],
                $annulatieDatum,
                $row['terugbetalingscode'] ?? null,
                (int)$row['bestellingsStatusId'],
                (int)$row['actiecodeGebruikt'],
                $row['bedrijfsnaam'],
                $row['btwNummer'],
                $row['voornaam'],
                $row['familienaam'],
                (int)$row['facturatieAdresId'],
                (int)$row['leveringsAdresId']
            );

            // Fetch order lines
            $lineRows = $this->orderDAO->getOrderLinesByOrderId($order->getOrderId());

            foreach ($lineRows as $line) {

                // Create Product entity
                $product = new Product(
                    (int)$line['productId'],
                    $line['ean'],
                    $line['naam'],
                    $line['description'],
                    (float)$line['prijs'],
                    (int)$line['weightInGrams'],
                    (int)$line['stock'],
                    (int)$line['minimumStock'],
                    (int)$line['maximumStock'],
                    (int)$line['deliveryTime'],
                    (int)$line['numberOrderedSupplier'],
                    (int)$line['maxNumberWarehousePlace'],
                    (int)$line['supplierId']
                );

                // Create OrderLine entity
                $orderLine = new OrderLine(
                    (int)$line['bestellijnId'],
                    (int)$line['bestelId'],
                    (int)$line['artikelId'],
                    (int)$line['aantalBesteld'],
                    (int)$line['aantalGeannuleerd']
                );

                // Attach product to order line
                $orderLine->setProduct($product);

                // Add order line to order
                $order->addOrderLine($orderLine);
            }

            $orders[] = $order;
        }

        return $orders;
    }
}
