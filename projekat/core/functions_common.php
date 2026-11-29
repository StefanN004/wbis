<?php

function get_final_price($price, $discount = 0) {

    if ($discount <= 0) {
        return $price;
    }

    return $price - ($price * $discount) / 100;

}

function common_redirect($url = '/') {

    global $_output;

    if (!empty($_output['messages']) || !empty($_output['errors'])) {
        $_SESSION['flash_messages'] = [
            'messages' => $_output['messages'],
            'errors' => $_output['errors']
        ];
    }

    header("Location: " . $url);
    exit;
}

?>