<?php

    if ($_POST) {

        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $phone = $_POST['phone'];
        $confirm_password = $_POST['confirm_password'];

        if (
            empty($username) or
            empty($email) or
            empty($password) or
            empty($confirm_password) or
            empty($phone)
        ) {
            $_output['errors'][] = "All fields are required.";
        }

        if (strlen($username) < 4) {
            $_output['errors'][] = "Username must be at least 4 characters long.";
        } 
        
        if (strlen($password) < 8) {
            $_output['errors'][] = "Password must be at least 8 characters long.";
        }

        if ($password != $confirm_password) {
            $_output['errors'][] = "Passwords do not match.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_output['errors'][] = "Invalid email address.";
        }

        if (empty($_output['errors'])) {

            $password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO `users` (username, email, password, phone)
                    VALUES(?, ?, ?, ?)";

            $stmt = mysqli_prepare($_db, $sql);

            if ($stmt) {

                mysqli_stmt_bind_param($stmt, 'ssss', $username, $email, $password, $phone);

                if (mysqli_stmt_execute($stmt)) {
                    $_output['messages'][] = 'Registration complete';
                    common_redirect(FILE_INDEX . '?module=login');
                } else {
                    $_output['errors'][] = "Registration failed. Please try again.";
                }

                mysqli_stmt_close($stmt);
            } else {
                $_output['errors'][] = "Registration failed. Please try again.";
            }
            
        }

    }

    $_output['view_name'] = DIR_VIEWS . 'page-register.php';

?>