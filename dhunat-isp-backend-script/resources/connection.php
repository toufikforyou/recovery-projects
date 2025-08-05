<?php
session_start();
session_regenerate_id();

date_default_timezone_set("Asia/Dhaka");

ob_start();

defined("DS") ? null : define("DS", DIRECTORY_SEPARATOR);

defined("A_FONT") ? null : define("A_FONT", __DIR__ . DS . "templates" . DS . "admin" . DS . "font");

defined("A_BACK") ? null : define("A_BACK", __DIR__ . DS . "templates" . DS . "admin" . DS . "back");

defined("FONT") ? null : define("FONT", __DIR__ . DS . "templates" . DS . "font");

defined("BACK") ? null : define("BACK", __DIR__ . DS . "templates" . DS . "back");


defined("DBHOST") ? null : define("DBHOST", "localhost");

defined("DBUSER") ? null : define("DBUSER", "root");

defined("DBPASS") ? null : define("DBPASS", "");

defined("DBNAME") ? null : define("DBNAME", "NETWORK");

$connection = mysqli_connect(DBHOST, DBUSER, DBPASS, DBNAME);

if ($connection === false) {
    die("DataBase Connection Failed!");
}
mysqli_set_charset($connection, "utf8");

require_once("functions.php");