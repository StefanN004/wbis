<?php

$resaurant_id = (int)($_GET['restaurant_id'] ?? 0);

if (!isset($_SESSION['user_id'])) {
    $_output['errors'][] = 'Please log in to complete your order.';
    common_redirect(FILE_INDEX . '?module=login');
    exit;
}

$cart = $_SESSION['carts'][$resaurant_id] ?? [];

if ($resaurant_id <= 0 or empty($cart)) {
    common_redirect(FILE_INDEX);
    exit;
}

$stmt = mysqli_prepare($_db, "SELECT * FROM `restaurants` WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $resaurant_id);
mysqli_stmt_execute($stmt);
$restaurant = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$restaurant) {
    common_redirect(FILE_ERROR404);
    exit;
}

$total = 0;

foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

$addresses = [];

$stmt = mysqli_prepare($_db, "SELECT * FROM `user_addresses` WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($address = mysqli_fetch_assoc($result)) {
    $addresses[] = $address;
}

mysqli_stmt_close($stmt);

if ($_POST) {

    $delivery_address = trim($_POST['delivery_address'] ?? "");
    $customer_note = trim($_POST['customer_note'] ?? "");

    if ($delivery_address == "") {
        $_output['errors'][] = "Delivery address is required.";
    } else {
        $sql = "INSERT INTO `orders` (`user_id`, `restaurant_id`, `delivery_address`, `total_price`, `status`, `customer_note`, `created_at`, `updated_at`)
                VALUES (?, ?, ?, ?, 'pending', ?, NOW(), NOW())";

        $stmt = mysqli_prepare($_db, $sql);
        mysqli_stmt_bind_param($stmt, 'iisds', $_SESSION['user_id'], $resaurant_id, $delivery_address, $total, $customer_note);

        if (mysqli_stmt_execute($stmt)) {
            $order_id = mysqli_insert_id($_db);
            mysqli_stmt_close($stmt);

            $sql = "INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
                    VALUES (?, ?, ?, ?)";

            $stmt_item = mysqli_prepare($_db, $sql);

            foreach ($cart as $item) {

                $product_id = (int)$item['id'];
                $quantity = (int)$item['quantity'];
                $price = (float)$item['price'];

                mysqli_stmt_bind_param($stmt_item, 'iiid', $order_id, $product_id, $quantity, $price);
                mysqli_stmt_execute($stmt_item);
            }

            mysqli_stmt_close($stmt_item);

            if (isset($_POST['save_address'])) {

                $stmt = mysqli_prepare($_db, 'SELECT id FROM `user_addresses` 
                                                WHERE user_id = ? AND address = ? 
                                                LIMIT 1');
                
                mysqli_stmt_bind_param($stmt, 'is', $_SESSION['user_id'], $delivery_address);
                mysqli_stmt_execute($stmt);

                $exists = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                mysqli_stmt_close($stmt);

                if (!$exists) {

                    $stmt = mysqli_prepare($_db, "INSERT INTO `user_addresses` (`user_id`, `address`) VALUES (?, ?)");
                    mysqli_stmt_bind_param($stmt, 'is', $_SESSION['user_id'], $delivery_address);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);

                }

            }

            unset($_SESSION['carts'][$resaurant_id]);
            $_output['messages'][] = "Order placed successfully.";
            common_redirect(FILE_INDEX);
            exit;
        } else {
            mysqli_stmt_close($stmt);
            $_output['errors'][] = "Failed to place an order, try again later.";
        }

    }

}

$_output['view_name'] = DIR_VIEWS . 'page-checkout.php';

?>