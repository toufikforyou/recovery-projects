<?php
session_start();
session_unset();
session_destroy();
extract($_COOKIE);
extract($_SESSION);
setcookie("user_t", $user_t, time() - (84600 * 366), "/");

header("Location: login.php");