<?php

    if ($_POST) {

        $username = $_POST['username'];
        $password = $_POST['password'];

        if (
            empty($username) or
            empty($password) 
        ) {
            $_output['errors'][] = "All fields are required.";
        }

        if (empty($_output['errors'])) {

            $sql = "SELECT id, password, user_level FROM `users`
                    WHERE `username` = ?";

            $stmt = mysqli_prepare($_db, $sql);

            if ($stmt) {

                mysqli_stmt_bind_param($stmt, 's', $username);
                
                if (mysqli_stmt_execute($stmt)) {
                    $result = mysqli_stmt_get_result($stmt);
                    $user = mysqli_fetch_assoc($result);
                    mysqli_stmt_close($stmt);

                    if ($user and password_verify($password, $user['password'])) {
                        session_regenerate_id(true);
                    
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_level'] = $user['user_level'];
                        $_SESSION['username'] = $username;

                        if ($user['user_level'] == USER_LEVEL_MOD) {
                            $sql = "SELECT id FROM `restaurants` WHERE admin_id = {$user['id']} LIMIT 1";
                            $res_rest = mysqli_query($_db, $sql);
                            $restaurant = mysqli_fetch_assoc($res_rest);

                            if ($restaurant) {
                                $_SESSION['restaurant_id'] = (int)$restaurant['id'];
                            }
                        }

                        $_output['messages'][] = "Login successful.";
                        common_redirect(FILE_INDEX);
                        exit;
                    } else {
                        $_output['errors'][] = "Invalid username/password.";
                    }
                } else {
                    mysqli_stmt_close($stmt);
                }

            } else {
                $_output['errors'][] = 'Login failed, try again.';
            }

        }

    }

    $_output['view_name'] = DIR_VIEWS . 'page-login.php';

?>