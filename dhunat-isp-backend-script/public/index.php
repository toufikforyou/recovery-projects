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
                <span><i style="margin-right: 10px;" class="fas fa-house-damage"></i> Dashboard</span>
            </div>
            <!-- This div is dashboard item vew in html tags -->
            <div class="userForm">
                <div class="contentHead">
                    <span><strong>Website Overview</strong></span>
                </div>
                <!-- This div is user visit & registration & logIn member in html tags -->
                <div class="userOverView">
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <!-- This div user visitor number show in html tags -->
                            <div class="box_user">
                                <i id="boxIconStyle" class="fas fa-mail-bulk"></i>
                                <span id="total-massage"></span>
                                <p>Total Massage</p>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12">
                            <!-- This div user number show in html tags -->
                            <div class="box_user">
                                <i id="boxIconStyle" class="fas fa-satellite"></i>
                                <span id="total-user"></span>
                                <p>Dish User's</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <!-- This div page number show in html tags -->
                            <div class="box_user">
                                <i id="boxIconStyle" class="fab fa-pagelines"></i>
                                <span id="requestion-user"></span>
                                <p>Register User's</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <!-- This div registration membar number show in html tags -->
                            <div class="box_user">
                                <i id="boxIconStyle" class="fas fa-users-cog"></i>
                                <span id="admin-user"></span>
                                <p>Administors</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <!-- This div user visitor number show in html tags -->
                            <div class="box_user">
                                <i id="boxIconStyle" class="fas fa-broadcast-tower"></i>
                                <span id="line-report"></span>
                                <p>Line Report</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <!-- This div user visitor number show in html tags -->
                            <div class="box_user">
                                <i id="boxIconStyle" class="fas fa-user-friends"></i>
                                <span id="biller-user"></span>
                                <p>Biller User's</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </section>

    <?php include(A_FONT . DS . "script_tag.php"); ?>
</body>

</html>