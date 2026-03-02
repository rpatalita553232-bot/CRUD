<?php

// Validate numbers (reject negative values)
function validateNumber($number) {
    if (!is_numeric($number) || $number < 0) {
        return false;
    }
    return true;
}

// Compute total
function computeTotal($price, $qty) {
    return $price * $qty;
}

// Redirect
function redirect($page) {
    header("Location: $page");
    exit();
}
?>