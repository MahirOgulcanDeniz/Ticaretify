<?php

// Siparişi ürünleriyle birlikte tek sorguda getirir.
// user_id koşulu sayesinde kullanıcı yalnızca kendi siparişini görebilir.
// Ad ve fiyat sipariş anındaki değerdir, görsel ve kategori güncel üründen gelir.
function getOrderWithItems(PDO $conn, int $order_id, int $user_id): array
{
    $stmt = $conn->prepare("SELECT o.order_id, o.order_status, o.order_cost,
                                   oi.product_id, oi.product_name, oi.product_price, oi.product_quantity,
                                   p.product_image, p.product_category
                            FROM orders o
                            JOIN order_items oi ON oi.order_id = o.order_id
                            JOIN products p ON p.product_id = oi.product_id
                            WHERE o.order_id = ? AND o.user_id = ?
                            ORDER BY oi.item_id");
    $stmt->execute([$order_id, $user_id]);

    return $stmt->fetchAll();
}
