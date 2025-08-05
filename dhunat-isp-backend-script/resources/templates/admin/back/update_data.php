<?php
require("../../../customfunction.php");

if (isset($_POST['admin-update-id'])) {
    $updateAdmin = new ADMINCLASS();
    $updateAdmin->admin_update_data($_POST);
}
if (isset($_POST['biller-update-id'])) {
    $updateBiller = new BILLERCLASS();
    $updateBiller->biller_update_data($_POST);
}
if (isset($_POST['village_update_id'])) {
    $updateVillage = new VILLAGECLASS();
    $updateVillage->village_update_data($_POST);
}
if (isset($_POST['customerUpdate_id'])) {
    $update_ctm = new CUSTOMERCLASS();
    $update_ctm->update_customer($_POST);
}
if (isset($_POST['line_status'])) {
    $line_status = new CUSTOMERCLASS();
    $line_status->line_status($_POST);
}
if (isset($_POST['checkReport'])) {
    $checkReport = new CUSTOMERCLASS();
    $checkReport->chackReport($_POST);
}
if (isset($_POST['solvedReport'])) {
    $solvedReport = new CUSTOMERCLASS();
    $solvedReport->solvedReport($_POST);
}