<?php require_once("../resources/connection.php"); ?>
<?php
if (!isset($_SESSION['user_t'])) {
    if (!isset($_COOKIE['user_t'])) {
        address("logout.php");
    }
}
extract($_COOKIE);
extract($_SESSION);

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <?php include(A_FONT . DS . "head_tag.php"); ?>
    <?php include(A_FONT . DS . "custom_style.php"); ?>
</head>

<body>
    <?php include(A_FONT . DS . "header.php"); ?>
    <section id="mainSection">
        <?php include(A_FONT . DS . "sitebar_menu.php"); ?>
        <!-- This section is dashboard control in html tags -->
        <section id="contentBody">
            <div class="contentHeader">
                <span><i style="margin-right: 10px;" class="fas fa-file-invoice-dollar"></i>Bill Payment</span>
            </div>
            <!--== CONTENT ==-->
            <div class="userForm">
                <div class="formItems">
                    <div class="card">
                        <div class="card-body">
                            <div class="formStyle">
                                <form id="searchCustomer" method="post">
                                    <div class="form-style">
                                        <input name="username" type="number" id="username"
                                            placeholder="কাস্টমার আইডি অথবা মোবাইল">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-button" style="margin-bottom: 20px;">
                                        <button id="findCUSTOMER" type="submit">
                                            <i class="fas fa-search"></i> সার্চ করুন
                                        </button>
                                    </div>
                                </form>
                                <div id="paymentCustomer"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </section>
    <script>
    $(document).ready(function() {
        $("#username").focus();

        $("#searchCustomer").on('submit', function(event) {
            event.preventDefault();
            // FUNCTION CALL IN JAVASCRIPT CODE
            findCustomerBill();
        });
    });
    </script>
    <?php include(A_FONT . DS . "script_tag.php"); ?>
</body>

</html>