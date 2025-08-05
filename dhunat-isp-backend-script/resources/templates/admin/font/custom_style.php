<?php
if (!isset($_SESSION['user_t'])) {
    if (!isset($_COOKIE['user_t'])) {
        die();
    }
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">