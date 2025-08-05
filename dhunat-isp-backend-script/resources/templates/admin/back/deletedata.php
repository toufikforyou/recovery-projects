<?php
require("../../../customfunction.php");

if (isset($_POST['village_delete_id'])) {
    $vlg_delete = new VILLAGECLASS();
    $v_id = string($_POST['village_delete_id']);
    $vlg_delete->onedeletedata("village", "VILLAGE_ID", $v_id);
}
if (isset($_POST['registerCustomerDelete'])) {
    $customerDelete = new CUSTOMERCLASS();
    $customerDelete->registerCustomerDelete($_POST);
}