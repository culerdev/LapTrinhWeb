<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productname = $_POST['productname'];
    $productprice = $_POST['productprice'];

    if (!isset($_SESSION['products'])) {
        $_SESSION['products'] = [];
    }

    array_push($_SESSION['products'], [
        'name' => $productname,
        'price' => $productprice
    ]);

    header(header: 'Location: bai3_session.php');
    exit;
}

?>