<?php

if (!isset($_SESSION['user_id'])) {
    common_redirect(FILE_INDEX . '?module=login');
    exit;
}

$restaurant_id = (int)($_GET['id'] ?? 0);

if ($restaurant_id <= 0) {
    common_redirect(FILE_ERROR404);
    exit;
}

$stmt = mysqli_prepare($_db, "SELECT id, name, admin_id FROM `restaurants` WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $restaurant_id);
mysqli_stmt_execute($stmt);
$restaurant = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$restaurant) {
    common_redirect(FILE_ERROR404);
    exit;
}

$restaurant_id = (int)$restaurant['id'];

if ($restaurant['admin_id'] != $_SESSION['user_id'] && ($_SESSION['user_level'] ?? 0) < 3) {
    common_redirect(FILE_INDEX);
    exit;
}

$sql = "SELECT COUNT(*) AS total_orders,
            COALESCE(SUM(CASE WHEN status != 'cancelled' THEN total_price ELSE 0 END), 0) AS total_revenue,
            COALESCE(AVG(CASE WHEN status != 'cancelled' THEN total_price END), 0) AS average_order_value,
            SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_orders
        FROM `orders` WHERE restaurant_id = {$restaurant_id}";

$stats = mysqli_fetch_assoc(mysqli_query($_db, $sql));

$daily_sales = [];

$sql = "SELECT 
            DATE(created_at) AS order_date,
            COUNT(*) AS orders_count,
            SUM(total_price) AS daily_revenue
        FROM `orders` WHERE restaurant_id = {$restaurant_id}
        AND status != 'cancelled' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DATE(created_at)
        ORDER BY order_date ASC";

$result = mysqli_query($_db, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $daily_sales[] = $row;
    }
}

$category_sales = [];

$sql = "
    SELECT mc.name AS category_name,
        SUM(oi.quantity) AS total_qty,
        SUM(oi.quantity * oi.unit_price) AS category_revenue
    FROM `order_items` oi
    JOIN `orders` o ON o.id = oi.order_id
    JOIN `products` p ON p.id = oi.product_id
    JOIN `menu_categories` mc ON mc.id = p.category_id
    WHERE o.restaurant_id = {$restaurant_id} AND o.status != 'cancelled'
    GROUP BY mc.id, mc.name
    ORDER BY category_revenue DESC";

$result = mysqli_query($_db, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $category_sales[] = $row;
    }
}

$top_products = [];

$sql = "
    SELECT p.name AS product_name,
        SUM(oi.quantity) AS total_sold,
        SUM(oi.quantity * oi.unit_price) AS product_revenue
    FROM `order_items` oi
    JOIN `orders` o ON o.id = oi.order_id
    JOIN `products` p ON p.id = oi.product_id
    WHERE o.restaurant_id = {$restaurant_id} AND o.status != 'cancelled'
    GROUP BY p.id, p.name
    ORDER BY total_sold DESC
    LIMIT 5";

$result = mysqli_query($_db, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $top_products[] = $row;
    }
}


$_output['view_name'] = DIR_VIEWS . "page-analytics.php";

?>