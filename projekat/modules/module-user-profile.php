<?php

    $orders = [];

    if (isset($_SESSION['user_id'])) {

        $id = (int)$_SESSION['user_id'];

        $sql = "SELECT * FROM `users`
                WHERE id = ?";
        
        $stmt = mysqli_prepare($_db, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, 'i', $id);

            if (mysqli_stmt_execute($stmt)) {

                $result = mysqli_stmt_get_result($stmt);
                $user = mysqli_fetch_assoc($result);

            }

            mysqli_stmt_close($stmt);

        }

        $sql = "SELECT o.id, o.total_price, o.status, o.created_at,
                       r.name AS restaurant_name, r.image_path AS restaurant_image,
                       GROUP_CONCAT(CONCAT(p.name, ' x', oi.quantity) SEPARATOR ', ') AS items_list
                FROM `orders` o
                JOIN `restaurants` r ON r.id = o.restaurant_id
                JOIN `order_items` oi ON oi.order_id = o.id
                JOIN `products` p ON p.id = oi.product_id
                WHERE o.user_id = ?
                GROUP BY o.id
                ORDER BY o.created_at DESC
                LIMIT 20";

        $stmt = mysqli_prepare($_db, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, 'i', $id);

            if (mysqli_stmt_execute($stmt)) {

                $result = mysqli_stmt_get_result($stmt);
                $orders = mysqli_fetch_all($result, MYSQLI_ASSOC);

            }

            mysqli_stmt_close($stmt);

        }

    }

    $_output['view_name'] = DIR_VIEWS . 'page-user-profile.php';

?>