<?php
if (!isset($_SESSION['user_t'])) {
    if (!isset($_COOKIE['user_t'])) {
        die();
    }
}
?>
<link href="https://cdn.datatables.net/1.10.23/css/dataTables.bootstrap4.min.css" rel="stylesheet">