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
                <span><i style="margin-right: 10px;" class="fas fa-exclamation-triangle"></i>Report Dish</span>
            </div>
            <!--== CONTENT ==-->
            <div class="userTable">
                <div class="formItems">
                    <div class="card">
                        <div class="card-body">
                            <div class="formStyle">
                                <?php include(A_FONT . DS . "report.php"); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- MODAL SECTION -->
            <section id="modal">
                <div class="modal fade" id="reportDish">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div id="reportDataModal" class="modal-content"></div>
                    </div>
                </div>
            </section>
        </section>
    </section>
    <script>
    $(document).ready(function() {
        //code
        $(".link").on('click', function() {
            const report_id = $(this).attr("data-id");
            report_show(report_id);
        });
    });
    </script>
    <?php include(A_FONT . DS . "script_tag.php"); ?>

    <!-- Data Table Javascript -->
    <?php include(A_FONT . DS . "datatablejs.php"); ?>

</body>

</html>