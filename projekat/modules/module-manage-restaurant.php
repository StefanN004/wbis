<?php

if (!isset($_SESSION['user_id'])) {
    common_redirect(FILE_INDEX . "?module=login");
    exit;
}

$rid = (int)($_GET['id'] ?? 0);

if ($rid <= 0) {
    common_redirect(FILE_ERROR404);
    exit;
}

$is_admin = (int)($_SESSION['user_level'] ?? 0) >= 3;
$is_owner = isset($_SESSION['restaurant_id']) && (int)$_SESSION['restaurant_id'] === $rid;

if (!$is_admin && !$is_owner) {
    common_redirect(FILE_INDEX);
    exit;
}

$categories = [];

$sql = "SELECT id, name FROM `menu_categories` WHERE restaurant_id = {$rid} ORDER BY name ASC";
$result = mysqli_query($_db, $sql);

if ($result) {
    while ($category = mysqli_fetch_assoc($result)) {
        $categories[] = $category;
    }
}

$products = [];

$sql = "SELECT p.*, mc.name AS category_name
        FROM `products` p
        JOIN `menu_categories` mc ON mc.id = p.category_id
        WHERE mc.restaurant_id = {$rid}
        ORDER BY mc.name ASC, p.name ASC";

$result = mysqli_query($_db, $sql);

if ($result) {
    while ($product = mysqli_fetch_assoc($result)) {
        $products[] = $product;
    }
}


$action = $_GET['action'] ?? '';

if ($_POST && $action) {

    if ($action === 'add-category') {
        $name = trim($_POST['name'] ?? '');

        if ($name === '') {
            $_output['errors'][] = "Category name is required.";
        } else {
            foreach ($categories as $cat) {
                if (strcasecmp($cat['name'], $name) === 0) {
                    $_output['errors'][] = "There's already a category with this name.";
                    break;
                }
            }
        }

        if (empty($_output['errors'])) {
            $stmt = mysqli_prepare($_db, "INSERT INTO `menu_categories` (restaurant_id, name) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, 'is', $rid, $name);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            common_redirect(FILE_INDEX . "?module=manage-restaurant&id={$rid}");
            exit;
        }

    } else if ($action === 'remove-category') {

        $cat_id = (int)($_POST['category_id'] ?? 0);

        if ($cat_id > 0) {
            $sql = "SELECT COUNT(*) AS count FROM `products` WHERE category_id = {$cat_id}";
            $count = (int)mysqli_fetch_assoc(mysqli_query($_db, $sql))['count'];

            if ($count > 0) {
                $_output['errors'][] = "Cannot delete category because it still contains {$count} product(s).";
            } else {
                mysqli_query($_db, "DELETE FROM `menu_categories` WHERE id = {$cat_id} AND restaurant_id = {$rid}");
                $_output['messages'][] = 'Successfuly removed the category.';
                common_redirect(FILE_INDEX . "?module=manage-restaurant&id={$rid}");
                exit;
            }
        }

    } else if ($action === 'add-product') {

        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $image_url = trim($_POST['image_url'] ?? '');
        $product_category = (int)($_POST['category_id'] ?? 0);

        if ($name === '' || $price <= 0 || $description === '' || $product_category <= 0) {
            $_output['errors'][] = "All fields are required and price must be greater than 0.";
        } else {
            $valid_category = false;
            foreach ($categories as $cat) {
                if ((int)$cat['id'] === $product_category) {
                    $valid_category = true;
                    break;
                }
            }

            if (!$valid_category) {
                $_output['errors'][] = "Selected category does not exist.";
            }
        }

        if (empty($_output['errors'])) {
            $sql = "INSERT INTO `products` (name, price, description, image_path, category_id)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($_db, $sql);
            mysqli_stmt_bind_param($stmt, 'sdssi', $name, $price, $description, $image_url, $product_category);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            $_output['messages'][] = "Successfuly added a product.";
            common_redirect(FILE_INDEX . "?module=manage-restaurant&id={$rid}");
            exit;
        }

    } else if ($action === 'update-product') {

        $prod_id = (int)($_POST['product_id'] ?? 0);
        $price = (float)($_POST['price'] ?? 0);
        $discount = max(0, min(100, (int)($_POST['discount'] ?? 0)));
        $is_available = isset($_POST['is_available']) ? 1 : 0;

        if ($prod_id > 0 && $price > 0) {
            $sql = "UPDATE `products` p
                    JOIN `menu_categories` mc ON mc.id = p.category_id
                    SET p.price = {$price}, p.discount = {$discount}, p.is_available = {$is_available}
                    WHERE p.id = {$prod_id} AND mc.restaurant_id = {$rid}";
            mysqli_query($_db, $sql);

            common_redirect(FILE_INDEX . "?module=manage-restaurant&id={$rid}");
            exit;
        } else {
            $_output['errors'][] = "Price must be greater than 0.";
        }

    } else if ($action === 'remove-product') {

        $prod_id = (int)($_POST['product_id'] ?? 0);

        if ($prod_id > 0) {
            $sql = "DELETE p FROM `products` p
                    JOIN `menu_categories` mc ON mc.id = p.category_id
                    WHERE p.id = {$prod_id} AND mc.restaurant_id = {$rid}";
            mysqli_query($_db, $sql);

            common_redirect(FILE_INDEX . "?module=manage-restaurant&id={$rid}");
            exit;
        }

    }

}


$_output['view_name'] = DIR_VIEWS . "page-manage-restaurant.php";

?>