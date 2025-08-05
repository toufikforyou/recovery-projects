<?php
require("../../../connection.php");

if (isset($_POST['totalsmg'])) {
    $smg = new INDEX_REPORT();
    $smg->totalsmg("https://esms.mimsms.com/miscapi/C200831561065305be7910.98731480/getBalance");
}
if (isset($_POST['dishuser'])) {
    $dish_user = new INDEX_REPORT();
    $dish_user->all_user('CUSTOMER_ID', 'customer');
}
if (isset($_POST['pendinguser'])) {
    $pending_user = new INDEX_REPORT();
    $pending_user->all_user('ID', 'register_customer');
}
if (isset($_POST['adminuser'])) {
    $admin_user = new INDEX_REPORT();
    $admin_user->all_user('ADMIN_ID', 'admin');
}
if (isset($_POST['billeruser'])) {
    $admin_user = new INDEX_REPORT();
    $admin_user->all_user('BILLER_ID', 'biller');
}
if (isset($_POST['totalreport'])) {
    $admin_user = new INDEX_REPORT();
    $admin_user->all_user('ID', 'report');
}


class INDEX_REPORT
{
    function all_user($row, $table)
    {
        $sql = "SELECT $row FROM $table";
        if (rows(query($sql)) > 0) {
            echo rows(query($sql));
        } else {
            echo "0";
        }
    }
    function totalsmg($url)
    {
        //echo file_get_contents()."<br/>";

        //curl in php
        if (file_get_contents($url)) {
            $total_Tk = preg_replace("/Your Balance is:BDT/", "", file_get_contents($url));
            echo $total_Tk /= 0.35; // Non masking sms
        } else {
            echo "API ERROR";
        }
    }
}