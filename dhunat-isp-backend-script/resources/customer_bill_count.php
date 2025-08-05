<?php
session_start();
session_regenerate_id();

date_default_timezone_set("Asia/Dhaka");

ob_start();

defined("DBHOST") ? null : define("DBHOST", "localhost");

defined("DBUSER") ? null : define("DBUSER", "root");

defined("DBPASS") ? null : define("DBPASS", "");

defined("DBNAME") ? null : define("DBNAME", "NETWORK");

$connection = mysqli_connect(DBHOST, DBUSER, DBPASS, DBNAME);

if ($connection === false) {
    die("DataBase Connection Failed!");
}
mysqli_set_charset($connection, "utf8");

class CustomerBill{
    function activeUser($con){
        $sql = "SELECT `CUSTOMER_ID`,`ACCOUNT`,`CREATE_DATE` FROM `customer` WHERE `ACCOUNT`=1";
        $result = mysqli_query($con,$sql);
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                $this->chackBill($con,$row['CUSTOMER_ID'],$row['CREATE_DATE']);
            }
        }
    }
    private function chackBill($con,$uid,$date){
        $sql = "SELECT `CUSTOMER` FROM `invoice_create` WHERE `CUSTOMER`='$uid'";
        $result = mysqli_query($con,$sql);
        if(mysqli_num_rows($result) > 0){
            
        }
    }
    
}
$obj = new CustomerBill();
$obj->activeUser($connection);