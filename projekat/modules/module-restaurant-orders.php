<?php 

if (!isset($_SESSION['user_id'])) {
    common_redirect(FILE_INDEX . '?module=login');
    exit;
}

$restaurant_id = (int)($_GET['id']?? 0);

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

if ($restaurant['admin_id'] != $_SESSION['user_id'] && ($_SESSION['user_level'] ?? 0) < 3) {
    common_redirect(FILE_INDEX);
    exit;
}

$restaurant_id = $restaurant['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['new_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['new_status'];
    $allowed_statuses = ['preparing', 'delivered', 'cancelled'];

    if ($order_id > 0 && in_array($new_status, $allowed_statuses, true)) {
        $stmt = mysqli_prepare($_db, "
            UPDATE `orders`
            SET status = ?
            WHERE id = ? AND restaurant_id = ? AND status IN ('pending', 'preparing')
        ");
        mysqli_stmt_bind_param($stmt, 'sii', $new_status, $order_id, $restaurant_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    common_redirect(FILE_INDEX . "?module=restaurant-orders&id={$restaurant_id}");
    exit;
}

$orders = [];
$sql = "SELECT o.*, u.username, u.phone
        FROM `orders` o
        JOIN `users` u ON u.id = o.user_id
        WHERE o.restaurant_id = {$restaurant_id}
        ORDER BY FIELD(o.status, 'pending', 'preparing', 'delivered', 'cancelled'), o.created_at DESC";

$result = mysqli_query($_db, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
}

$items_by_order = [];
$sql = "SELECT oi.order_id, oi.quantity, oi.unit_price, p.name AS product_name
        FROM `order_items` oi
        JOIN `orders` o ON o.id = oi.order_id
        JOIN `products` p ON p.id = oi.product_id
        WHERE o.restaurant_id = {$restaurant_id}";

$result = mysqli_query($_db, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $items_by_order[(int)$row['order_id']][] = $row;
    }
}

$_output['view_name'] = DIR_VIEWS . "page-restaurant-orders.php";

?>