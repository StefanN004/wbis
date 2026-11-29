<?php

    if (isset($_SESSION['user_id'])){
        session_unset();
        session_destroy();

        $_output['messages'][] = "You have successfully logged out.";
        common_redirect(FILE_INDEX);

    } else {
        $_output['errors'][] = "You are not logged in.";
    }

    $_output['view_name'] = DIR_VIEWS . 'page-home.php';

?>