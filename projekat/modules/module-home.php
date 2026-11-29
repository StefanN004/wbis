<?php

    $sql = "SELECT * FROM `restaurants`";
    $result = mysqli_query($_db, $sql);

    $restaurants = [];

    while ($restaurant = mysqli_fetch_assoc($result)) {
        $restaurants[] = $restaurant;
    }

    $_output['view_name'] = DIR_VIEWS . 'page-home.php';

?>