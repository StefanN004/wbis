<?php

if (($_SESSION['user_level'] ?? 0) !== USER_LEVEL_ADMIN) {
    common_redirect(FILE_ERROR404);
    exit;
}

$action = $_GET['action'] ?? 'list';
$id = (int)($_REQUEST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($action === 'delete') {
        if ($id > 0) {
            $stmt = mysqli_prepare($_db, "UPDATE `restaurants` SET is_active = 0 WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $_output['messages'][] = "Restaurant deactivated successfully.";
            } else {
                $_output['errors'][] = "Restaurant is already deactivated or does not exist.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $_output['errors'][] = "Invalid restaurant ID.";
        }

        $action = 'list';
    }

    if ($action === 'add') {
        $admin_id    = (int)($_POST['admin_id'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 0);
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $address     = trim($_POST['address'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');
        $image_url   = trim($_POST['image_url'] ?? '');
        $is_active   = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '' || $address === '' || $phone === '') {
            $_output['errors'][] = "Name, address and phone are required.";
        } else {
            $owner_id = $admin_id > 0 ? $admin_id : null;
            $cat_id   = $category_id > 0 ? $category_id : null;

            $stmt = mysqli_prepare($_db, "INSERT INTO `restaurants` (admin_id, category_id, name, description, address, phone, image_path, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'iisssssi', $owner_id, $cat_id, $name, $description, $address, $phone, $image_url, $is_active);

            if (mysqli_stmt_execute($stmt)) {
                $new_rid = mysqli_insert_id($_db);
                if ($owner_id) {
                    mysqli_query($_db, "UPDATE `users` SET restaurant_id = {$new_rid} WHERE id = {$owner_id}");
                }
                $_output['messages'][] = "Restaurant created successfully.";
                $action = 'list';
            } else {
                $_output['errors'][] = "Could not create restaurant.";
            }

            mysqli_stmt_close($stmt);
        }
    }

    if ($action === 'edit' && $id > 0) {
        $admin_id    = (int)($_POST['admin_id'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 0);
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $address     = trim($_POST['address'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');
        $image_url   = trim($_POST['image_url'] ?? '');
        $is_active   = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '' || $address === '' || $phone === '') {
            $_output['errors'][] = "Name, address and phone are required.";
        } else {
            $owner_id = $admin_id > 0 ? $admin_id : null;
            $cat_id   = $category_id > 0 ? $category_id : null;

            $stmt = mysqli_prepare($_db, "UPDATE `restaurants` SET admin_id = ?, category_id = ?, name = ?, description = ?, address = ?, phone = ?, image_path = ?, is_active = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'iisssssii', $owner_id, $cat_id, $name, $description, $address, $phone, $image_url, $is_active, $id);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_query($_db, "UPDATE `users` SET restaurant_id = NULL WHERE restaurant_id = {$id}");
                if ($owner_id) {
                    mysqli_query($_db, "UPDATE `users` SET restaurant_id = {$id} WHERE id = {$owner_id}");
                }
                $_output['messages'][] = "Restaurant updated successfully.";
                $action = 'list';
            } else {
                $_output['errors'][] = "Could not update restaurant.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}

if ($action === 'add' || ($action === 'edit' && $id > 0)) {

    // Lista korisnika i kategorija restorana za <select> u formi
    $users_list = mysqli_fetch_all(mysqli_query($_db, "SELECT id, username FROM `users` WHERE is_active = 1 ORDER BY username ASC"), MYSQLI_ASSOC);
    $categories_list = mysqli_fetch_all(mysqli_query($_db, "SELECT id, name FROM `restaurant_categories` ORDER BY name ASC"), MYSQLI_ASSOC);

    if ($action === 'edit') {
        $stmt = mysqli_prepare($_db, "SELECT * FROM `restaurants` WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $edit_restaurant = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if (!$edit_restaurant) {
            common_redirect(FILE_INDEX . '?module=restaurants');
            exit;
        }
    }

    $_output['view_name'] = DIR_VIEWS . 'page-restaurant-form.php';

} else {

    $per_page = 15;
    $current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

    $result = mysqli_query($_db, "SELECT COUNT(*) FROM `restaurants`");
    $total_restaurants = (int)mysqli_fetch_row($result)[0];

    $total_pages = (int)ceil($total_restaurants / $per_page);
    $current_page = min($current_page, max(1, $total_pages));
    $offset = ($current_page - 1) * $per_page;

    $sql = "SELECT r.*, u.username AS admin_username, rc.name AS category_name
            FROM `restaurants` r
            LEFT JOIN `users` u ON u.id = r.admin_id
            LEFT JOIN `restaurant_categories` rc ON rc.id = r.category_id
            ORDER BY r.id ASC
            LIMIT $per_page OFFSET $offset";
    $restaurants = mysqli_fetch_all(mysqli_query($_db, $sql), MYSQLI_ASSOC);

    $_output['view_name'] = DIR_VIEWS . 'page-restaurants.php';

}