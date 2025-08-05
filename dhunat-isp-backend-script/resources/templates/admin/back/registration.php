<?php
if (!isset($_SESSION['user_t'])) {
    if (!isset($_COOKIE['user_t'])) {
        die();
    }
}

require("../../../customfunction.php");

if (isset($_POST['admin-mobail'])) {
    $admin = new ADMINCLASS();
    $admin->adminmatch($_POST);
}

if (isset($_POST['biller-mobail'])) {
    $billerMatch = new BILLERCLASS();
    $billerMatch->billermatch($_POST);
}

if (isset($_POST['customer-mobail'])) {
    $cstMatch = new CUSTOMERCLASS();
    $cstMatch->cstmatch($_POST);
}
if (isset($_POST['report-customer'])) {
    $reportCustomer = new CUSTOMERCLASS();
    $reportCustomer->reportmatch($_POST);
}

if (isset($_POST['village'])) {
    $villageMatch = new VILLAGECLASS();
    $villageMatch->villagematch($_POST);
}
if (isset($_POST['payment_customer_id'])) {
    $paymentDish = new PAYMENT();
    $paymentDish->paymentDish($_POST);
}