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
    <link rel="stylesheet" href="css/payment-biller.css">
    <?php include(A_FONT . DS . "custom_style.php"); ?>
</head>

<body>
    <?php include(A_FONT . DS . "header.php"); ?>
    <section id="mainSection">
        <?php include(A_FONT . DS . "sitebar_menu.php"); ?>
        <!-- This section is dashboard control in html tags -->
        <section id="contentBody">
            <div class="contentHeader">
                <span><i style="margin-right: 10px;" class="fas fa-file-invoice"></i>Debit and Credit</span>
            </div>
            <!--== CONTENT ==-->
            <div class="payment-from">
                <div class="card">
                    <div class="card-body">
                        <div class="payment-details">
                            <div class="payment-header">
                                <h3>সর্বমোট অর্থ প্রদানের ইতিহাস</h3>
                            </div>
                            <div class="payment-in-out">
                                <div class="billerIn">
                                    <div class="moneyIn">
                                        <h5>সর্বমোট বিল উত্তোলন</h5>
                                        <span>3600 Tk.</span>
                                    </div>
                                </div>
                                <div class="billerOut">
                                    <div class="moneyOut">
                                        <h5>সর্বমোট বিল জমা</h5>
                                        <span>3600 Tk.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="text-center">
                            <h5>উত্তোলনের হিসাবঃ</h5>
                        </div>
                        <div class="one-biler">
                            <div class="biller_info">
                                <li>নামঃ
                                    <span>তৌফিক হাসান</span>
                                </li>
                            </div>
                            <div class="paytotal">
                                <span>120 ৳</span>
                            </div>
                        </div>
                        <div class="one-biler">
                            <div class="biller_info">
                                <li>নামঃ
                                    <span>তৌফিক হাসান</span>
                                </li>
                            </div>
                            <div class="paytotal">
                                <span>120 ৳</span>
                            </div>
                        </div>
                    </div>
                </div>
        </section>
    </section>
    <script>
    $(document).ready(function() {
        //code
    });
    </script>
    <?php include(A_FONT . DS . "script_tag.php"); ?>

</body>

</html>