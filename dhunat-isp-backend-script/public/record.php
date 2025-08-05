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
                <span><i style="margin-right: 10px;" class="fas fa-wave-square"></i>Record</span>
            </div>
            <!--== CONTENT ==-->
            <div class="userForm">
                <div class="formItems">
                    <div class="card">
                        <div class="card-body">
                            <?php include(A_FONT . DS . "all_village.php"); ?>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="contentHeader">
                <span><i style="margin-right: 10px;" class="fas fa-recycle fa-spin"></i>Month Fees Rate</span>
            </div>

            <div class="userForm">
                <div class="formItems">
                    <div class="card">
                        <div class="card-body">
                            <div class="formStyle">
                                <form id="fixedBill" method="POST">
                                    <div class="form-style">
                                        <input id="billFixed" type="number" value="100"
                                            placeholder="টাকার পরিমান লিখুন।">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-button">
                                        <button type="submit"><i class="far fa-paper-plane"></i> আপডেট করুন</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <section id="modal">
                <div class="modal fade" id="villageData">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div id="village_data" class="modal-content"></div>
                    </div>
                </div>

                <div class="modal fade" id="villageUpdate">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div id="villageUpdateData"></div>
                        </div>
                    </div>
                </div>
            </section>
        </section>
    </section>
    <script>
    $(document).ready(function() {

        $(".link").on('click', function() {
            const village_id = $(this).attr('id');
            villageDataShow(village_id);
        });
        $("#fixedBill").on('submit', function(event) {
            event.preventDefault();
            // FUNCTION CALL IN JAVASCRIPT CODE
            billUpdate();
        });
    });
    </script>
    <script src="js/country.js"></script>
    <?php include(A_FONT . DS . "script_tag.php"); ?>
</body>

</html>