<?php

    // ID restorana
    $id = $_GET['id'] ?? '';

    $categories = [];

    if (!$id or $id <= 0) {
        common_redirect(FILE_ERROR404);
        exit;
    }

    if ($_POST and isset($_POST['cart_action'])) {

        $product_id = (int)$_POST['product_id'] ?? 0;
        $cart_action = $_POST['cart_action'];

        if ($cart_action == 'add') {

            $stmt = mysqli_prepare($_db, "
                                    SELECT p.id, p.name, p.price, p.discount
                                    FROM products p
                                    JOIN menu_categories mc ON mc.id = p.category_id
                                    WHERE p.id = ? AND mc.restaurant_id = ? AND p.is_available = 1
            ");

            mysqli_stmt_bind_param($stmt, 'ii', $product_id, $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $product = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if ($product) {

                $final_price = get_final_price($product['price'], $product['discount']);

                if (isset($_SESSION['carts'][$id][$product_id])) {
                    $_SESSION['carts'][$id][$product_id]['quantity']++;
                } else {

                    $_SESSION['carts'][$id][$product_id] = [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => $final_price,
                        'quantity' => 1
                    ];

                }

            }

        }elseif ($cart_action == 'increase' && isset($_SESSION['carts'][$id][$product_id])) {

            $_SESSION['carts'][$id][$product_id]['quantity']++;

        } elseif ($cart_action == 'decrease' && isset($_SESSION['carts'][$id][$product_id])) {

            $_SESSION['carts'][$id][$product_id]['quantity']--;

            if ($_SESSION['carts'][$id][$product_id]['quantity'] <= 0) {
                unset($_SESSION['carts'][$id][$product_id]);
            }

        }

        common_redirect(FILE_INDEX . '?module=restaurant&id=' . $id);
        exit;

    }

    $restaurant = null;

    $sql = "SELECT * FROM `restaurants`
            WHERE id = ? AND is_active = 1
            LIMIT 1";

    $stmt = mysqli_prepare($_db, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $restaurant = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
    }

    if (!$restaurant) {

        common_redirect(FILE_ERROR404);
        exit;
    }

    $sql = "SELECT * FROM `menu_categories`
            WHERE restaurant_id = ?";

    $stmt = mysqli_prepare($_db, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        while ($category = mysqli_fetch_assoc($result)) {
            $categories[] = $category;
        }

        mysqli_stmt_close($stmt);
    }

    $sql = "SELECT 
                p.*, 
                mc.name AS category_name 
            FROM products p
            JOIN menu_categories mc ON p.category_id = mc.id
            WHERE mc.restaurant_id = ? AND p.is_available = 1";

    $stmt = mysqli_prepare($_db, $sql);

    $products = [];
    $promotions = [];

    if ($stmt) {
        
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        while ($product = mysqli_fetch_assoc($result)) {
            $products[] = $product;

            if ($product['discount'] > 0) {
                $promotions[] = $product;
            }
        }

        mysqli_stmt_close($stmt);
    }

    $_output['view_name'] = DIR_VIEWS . 'page-restaurant.php';

?>