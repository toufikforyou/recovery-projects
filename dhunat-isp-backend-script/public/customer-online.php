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
    <?php include(A_FONT . DS . "datatablecss.php"); ?>
    <?php include(A_FONT . DS . "custom_style.php"); ?>
</head>

<body>
    <?php include(A_FONT . DS . "header.php"); ?>
    <section id="mainSection">
        <?php include(A_FONT . DS . "sitebar_menu.php"); ?>
        <!-- This section is dashboard control in html tags -->
        <section id="contentBody">
            <div class="contentHeader">
                <span><i style="margin-right: 10px;" class="fas fa-satellite"></i>Online Customer</span>
            </div>
            <!--== CONTENT ==-->
            <div class="userTable">
                <div class="formItems">
                    <?php include(A_FONT . DS . "registercustomer.php"); ?>
                </div>
            </div>
            <!-- MODAL SECTION -->
            <section id="modal">
                <div class="modal fade" id="onlineCustomerData">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div id="registerUserModal" class="modal-content"></div>
                    </div>
                </div>
            </section>
        </section>
    </section>
    <script>
    $(document).ready(function() {
        //code
        $(".link").on('click', function() {
            const registerId = $(this).attr('data-id');
            showRegisterModal(registerId)
        });
    });
    </script>
    <?php include(A_FONT . DS . "script_tag.php"); ?>

    <!-- Data Table Javascript -->
    <?php include(A_FONT . DS . "datatablejs.php"); ?>

</body>

</html>