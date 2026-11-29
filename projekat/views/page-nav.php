
<?php
$role = $_SESSION['user_level'] ?? 0;
$current_module = $_GET['module'] ?? '';
?>

<?php if ($role === USER_LEVEL_ADMIN || $role === USER_LEVEL_MOD): ?>
    <nav>
        <?php if ($role === USER_LEVEL_ADMIN): ?>
            <a href="<?= FILE_INDEX ?>?module=users" class="<?= $current_module === 'users' ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i> Users
            </a>
            <a href="<?= FILE_INDEX ?>?module=restaurants" class="<?= $current_module === 'restaurants' ? 'active' : '' ?>">
                <i class="fa-solid fa-utensils"></i> Restaurants
            </a>
        <?php endif; ?>

        <?php if ($role === USER_LEVEL_MOD and isset($_SESSION['restaurant_id'])): ?>
            <a href="<?= FILE_INDEX ?>?module=restaurant&id=<?= (int)$_SESSION['restaurant_id'] ?>" class="<?= ($current_module === 'restaurant' && (int)($_GET['id'] ?? 0) === (int)$_SESSION['restaurant_id']) ? 'active' : '' ?>">
                <i class="fa-solid fa-store"></i> My Restaurant
            </a>
            <a href="<?= FILE_INDEX ?>?module=manage-restaurant&id=<?= (int)$_SESSION['restaurant_id'] ?>" class="<?= $current_module === 'manage-restaurant' ? 'active' : '' ?>">
                <i class="fa-solid fa-utensils"></i> Manage Menu
            </a>
            <a href="<?= FILE_INDEX ?>?module=restaurant-orders&id=<?= (int)$_SESSION['restaurant_id'] ?>" class="<?= $current_module === 'orders' ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-line"></i> Orders
            </a>
            <a href="<?= FILE_INDEX ?>?module=analytics&id=<?= (int)$_SESSION['restaurant_id'] ?>" class="<?= $current_module === 'analytics' ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-line"></i> Analytics
            </a>
        <?php endif; ?>
    </nav>
<?php endif; ?>