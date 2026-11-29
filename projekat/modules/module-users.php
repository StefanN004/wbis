<?php

if (($_SESSION['user_level'] ?? 0) !== USER_LEVEL_ADMIN) {
    common_redirect(FILE_ERROR404);
}

$user_levels = [
    USER_LEVEL_INACTIVE => 'Inactive',
    USER_LEVEL_USER     => 'User',
    USER_LEVEL_MOD      => 'Restaurant Moderator',
    USER_LEVEL_ADMIN    => 'System Admin'
];

$user_active = [
    1 => 'Active',
    0 => 'Deactivated'
];

$action = $_GET['action'] ?? 'list';
$id = (int)($_REQUEST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($action === 'delete') {
        if ($id === (int)($_SESSION['user_id'] ?? 0)) {
            $_output['errors'][] = "You cannot deactivate your own account.";
        } elseif ($id > 0) {
            $stmt = mysqli_prepare($_db, "UPDATE `users` SET is_active = 0 WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $_output['messages'][] = "User deactivated successfully.";
            } else {
                $_output['errors'][] = "User is already deactivated or does not exist.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $_output['errors'][] = "Invalid user ID.";
        }

        $action = 'list';
    }

    if ($action === 'add') {
        $username   = trim($_POST['username'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $password   = $_POST['password'] ?? '';
        $user_level = (int)($_POST['user_level'] ?? USER_LEVEL_USER);
        $is_active  = isset($_POST['is_active']) ? 1 : 0;

        if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 4) {
            $_output['errors'][] = "Please fill all fields properly (password min 4 chars).";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($_db, "INSERT INTO `users` (username, email, password, user_level, is_active, datereg) VALUES (?, ?, ?, ?, ?, NOW())");
            mysqli_stmt_bind_param($stmt, 'sssii', $username, $email, $hash, $user_level, $is_active);

            if (mysqli_stmt_execute($stmt)) {
                $_output['messages'][] = "User created successfully.";
                $action = 'list';
            } else {
                $_output['errors'][] = "Username or email already exists.";
            }

            mysqli_stmt_close($stmt);
        }
    }

    if ($action === 'edit' && $id > 0) {
        $username   = trim($_POST['username'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $password   = $_POST['password'] ?? '';
        $user_level = (int)($_POST['user_level'] ?? USER_LEVEL_USER);
        $is_active  = isset($_POST['is_active']) ? 1 : 0;

        if ($id === (int)($_SESSION['user_id'] ?? 0)) {
            $user_level = USER_LEVEL_ADMIN;
            $is_active = 1;
        }

        if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_output['errors'][] = "Invalid username or email.";
        } else {
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($_db, "UPDATE `users` SET username = ?, email = ?, password = ?, user_level = ?, is_active = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, 'sssiii', $username, $email, $hash, $user_level, $is_active, $id);
            } else {
                $stmt = mysqli_prepare($_db, "UPDATE `users` SET username = ?, email = ?, user_level = ?, is_active = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, 'ssiii', $username, $email, $user_level, $is_active, $id);
            }

            if (mysqli_stmt_execute($stmt)) {
                $_output['messages'][] = "User updated successfully.";
                $action = 'list';
            } else {
                $_output['errors'][] = "Could not update user (username or email might be taken).";
            }

            mysqli_stmt_close($stmt);
        }
    }
}

if ($action === 'add') {

    $_output['view_name'] = DIR_VIEWS . 'page-user-form.php';

} elseif ($action === 'edit' && $id > 0) {

    $stmt = mysqli_prepare($_db, "SELECT id, username, email, user_level, is_active 
                                    FROM `users` WHERE id = ?");

    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $edit_user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$edit_user) {
        common_redirect(FILE_INDEX . '?module=users');
    }

    $_output['view_name'] = DIR_VIEWS . 'page-user-form.php';

} else {

    $per_page = 15;
    $current_page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

    $sql = "SELECT COUNT(*) FROM `users`";
    $result = mysqli_query($_db, $sql);
    $total_users = (int) mysqli_fetch_row($result)[0];

    $total_pages = (int) ceil($total_users / $per_page);
    $current_page = min($current_page, max(1, $total_pages));

    $offset = ($current_page - 1) * $per_page;

    $result = mysqli_query($_db, "SELECT id, username, email, user_level, is_active, datereg 
                                    FROM `users` ORDER BY id ASC
                                    LIMIT $per_page OFFSET $offset");
    $users = mysqli_fetch_all($result, MYSQLI_ASSOC);

    $_output['view_name'] = DIR_VIEWS . 'page-users.php';

}